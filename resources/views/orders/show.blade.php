@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('orders.index') }}" class="text-sm text-amber-700 hover:underline">&larr; Kembali ke Pesanan Saya</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-4 mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Pesanan #{{ $order->order_number }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
            Status: {{ $order->status }}
        </span>
    </div>

    @if($order->status === 'UNPAID')
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="font-semibold text-amber-900 text-sm">Menunggu Pembayaran</p>
                <p class="text-xs text-amber-800 mt-0.5">
                    Total yang harus dibayar: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>.
                    (Nantinya tombol ini akan membuka popup Midtrans/Xendit).
                </p>
            </div>
            @if(app()->environment('local', 'testing'))
                <form action="{{ route('orders.simulate_pay', $order->order_number) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                        Simulasikan Pembayaran Sukses
                    </button>
                </form>
            @endif
        </div>
    @endif

    @php
        $steps = ['PAID' => 'Pembayaran Diterima', 'PREPARING' => 'Penyiapan Barang', 'SHIPPING' => 'Dalam Pengiriman', 'COMPLETED' => 'Selesai'];
        $orderFlow = ['UNPAID' => 0, 'PAID' => 1, 'PREPARING' => 2, 'SHIPPING' => 3, 'COMPLETED' => 4];
        $currentStep = $orderFlow[$order->status] ?? 0;
    @endphp

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        @php $i = 1; @endphp
        @foreach($steps as $code => $label)
            <div class="p-3 rounded-lg border text-center text-xs {{ $currentStep >= $i ? 'bg-emerald-50 border-emerald-300 text-emerald-800 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-400' }}">
                {{ $i }}. {{ $label }}
            </div>
            @php $i++; @endphp
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h2 class="font-bold text-slate-900 text-sm mb-3">Item Pesanan</h2>
            <div class="space-y-2 text-sm">
                @foreach($order->items as $item)
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span>{{ $item->product->name }} ({{ $item->quantity }} {{ $item->product->unit }})</span>
                        <span class="font-medium">Rp {{ number_format($item->price_at_purchase * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="flex justify-between text-slate-600 pt-1">
                    <span>Ongkos Kirim ({{ str_replace('_', ' ', $order->shipping_method) }})</span>
                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-bold text-slate-900 pt-1">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3"><strong>Alamat:</strong> {{ $order->shipping_address }}</p>
            @if($order->shipping_gmaps_url)
                <p class="text-xs mt-1">
                    <a href="{{ $order->shipping_gmaps_url }}" target="_blank" class="text-blue-600 font-medium hover:underline">
                        Buka Titik Pengiriman di Google Maps &nearr;
                    </a>
                </p>
            @endif
        </div>

        <div>
            <h2 class="font-bold text-slate-900 text-sm mb-3">Riwayat Penyiapan & Pengiriman</h2>
            <div class="space-y-3">
                @foreach($order->trackings as $track)
                    <div class="border-l-2 border-amber-500 pl-3 py-0.5 text-sm">
                        <p class="font-semibold text-slate-800 text-xs">{{ $track->status }} &bull; {{ $track->created_at->format('d M Y, H:i') }}</p>
                        <p class="text-slate-600 text-xs mt-0.5">{{ $track->note }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
