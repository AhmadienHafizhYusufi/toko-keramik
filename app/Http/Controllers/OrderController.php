<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTracking;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Auth::user()
            ->orders()
            ->with('items.product')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function checkout(): View|RedirectResponse
    {
        $items = Auth::user()
            ->cartItems()
            ->with('product')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda masih kosong.');
        }

        $subtotal = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('orders.checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'user' => Auth::user(),
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
            'shipping_method' => ['required', 'in:armada_toko,ambil_sendiri'],
        ]);

        $user = Auth::user();
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda masih kosong.');
        }

        $order = DB::transaction(function () use ($user, $cartItems, $validated) {
            $subtotal = 0;

            foreach ($cartItems as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                if ($product->stock < $item->quantity) {
                    abort(422, "Stok {$product->name} tidak mencukupi.");
                }
                $subtotal += $product->price * $item->quantity;
            }

            $shippingCost = $validated['shipping_method'] === 'armada_toko' ? 100000 : 0;

            $order = Order::create([
                'order_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $subtotal + $shippingCost,
                'shipping_address' => $validated['shipping_address'],
                'shipping_lat' => $user->latitude,
                'shipping_lng' => $user->longitude,
                'shipping_gmaps_url' => $user->gmaps_url,
                'shipping_method' => $validated['shipping_method'],
                'status' => 'UNPAID',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price_at_purchase' => $item->product->price,
                ]);
            }

            OrderTracking::create([
                'order_id' => $order->id,
                'status' => 'UNPAID',
                'note' => 'Pesanan dibuat, menunggu pembayaran.',
            ]);

            $user->cartItems()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $order->load(['items.product', 'trackings', 'refund']);

        return view('orders.show', compact('order'));
    }

    public function simulatePay(Order $order): RedirectResponse
    {
        abort_unless(app()->environment('local', 'testing'), 403);
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status !== 'UNPAID') {
            return redirect()->route('orders.show', $order->order_number);
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                if ($product->stock >= $item->quantity) {
                    $product->decrement('stock', $item->quantity);
                }
            }

            $order->update([
                'status' => 'PAID',
                'payment_type' => 'bca_va_simulasi',
            ]);

            OrderTracking::create([
                'order_id' => $order->id,
                'status' => 'PAID',
                'note' => 'Pembayaran berhasil diverifikasi (Simulasi Lokal). Pesanan diteruskan ke gudang untuk penyiapan barang.',
            ]);
        });

        return redirect()->route('orders.show', $order->order_number)
            ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diteruskan untuk penyiapan barang.');
    }
}
