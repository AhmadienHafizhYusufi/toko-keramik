<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = Auth::user()
            ->cartItems()
            ->with('product')
            ->get();

        $subtotal = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'action' => ['nullable', 'in:cart,buy_now'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $qty = min((int) $validated['quantity'], max(1, $product->stock));

        $cartItem = CartItem::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        if (($validated['action'] ?? 'cart') === 'buy_now') {
            $cartItem->quantity = $qty;
            $cartItem->save();

            return redirect()->route('checkout.index');
        }

        $cartItem->quantity = min(($cartItem->exists ? $cartItem->quantity : 0) + $qty, max(1, $product->stock));
        $cartItem->save();

        return redirect()->route('cart.index')->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . max(1, $cartItem->product->stock)],
        ]);

        $cartItem->update(['quantity' => $validated['quantity']]);

        return redirect()->route('cart.index')->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === Auth::id(), 403);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
