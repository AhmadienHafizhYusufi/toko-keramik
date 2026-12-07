@extends('layouts.app')

@section('title', $product->name . ' - TokoKeramik')

@section('content')
<div class="mb-4">
    <a href="{{ route('home') }}" class="text-sm text-amber-700 hover:underline">&larr; Kembali ke Katalog</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-2 gap-8"
     x-data="{
        qty: 1,
        price: {{ $product->price }},
        maxStock: {{ max(1, $product->stock) }},
        m2PerDus: {{ $product->specs['m2_per_dus'] ?? 0 }},
        formatRupiah(n) { return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
     }">
    <div class="bg-gradient-to-br from-slate-100 to-amber-50 rounded-xl flex items-center justify-center min-h-[280px] p-6">
        <div class="text-center">
            <span class="inline-block px-3 py-1 rounded-full bg-white text-amber-800 text-xs font-semibold border border-amber-200 mb-3">
                {{ strtoupper(str_replace('_', ' ', $product->category)) }}
            </span>
            <p class="text-slate-600 font-medium">{{ $product->name }}</p>
        </div>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900">{{ $product->name }}</h1>
        <p class="text-2xl font-bold text-amber-700 mt-2">
            {{ $product->formattedPrice() }} <span class="text-sm font-normal text-slate-500">/ {{ $product->unit }}</span>
        </p>

        <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $product->description }}</p>

        <div class="mt-5 border-t border-b border-slate-200 py-4 space-y-1.5 text-sm">
            @foreach(($product->specs ?? []) as $key => $value)
                <div class="flex justify-between">
                    <span class="text-slate-500 capitalize">{{ str_replace('_', ' ', $key) }}</span>
                    <span class="font-medium text-slate-800">{{ $value }}</span>
                </div>
            @endforeach
            <div class="flex justify-between">
                <span class="text-slate-500">Stok Tersedia</span>
                <span class="font-medium text-emerald-700">{{ $product->stock }} {{ $product->unit }}</span>
            </div>
        </div>

        <form action="{{ route('cart.store') }}" method="POST" class="mt-5">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div class="flex items-center justify-between mb-3">
                <label class="text-sm font-medium text-slate-700">Jumlah Beli ({{ $product->unit }})</label>
                <div class="flex items-center border border-slate-300 rounded-lg overflow-hidden">
                    <button type="button" @click="if(qty > 1) qty--" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 font-bold">-</button>
                    <input type="number" name="quantity" x-model.number="qty" min="1" :max="maxStock"
                           class="w-16 text-center py-1.5 text-sm focus:outline-none">
                    <button type="button" @click="if(qty < maxStock) qty++" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>
            </div>

            <div class="bg-slate-50 rounded-lg p-3 text-sm space-y-1 mb-5">
                <template x-if="m2PerDus > 0">
                    <div class="flex justify-between text-slate-600">
                        <span>Estimasi Luas Cakupan</span>
                        <span class="font-semibold" x-text="(qty * m2PerDus).toFixed(2) + ' m²'"></span>
                    </div>
                </template>
                <div class="flex justify-between text-slate-900 font-bold">
                    <span>Subtotal</span>
                    <span x-text="formatRupiah(qty * price)"></span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <button type="submit" name="action" value="cart"
                        class="w-full py-2.5 px-4 rounded-lg border-2 border-amber-600 text-amber-700 font-semibold text-sm hover:bg-amber-50">
                    + Masukkan Keranjang
                </button>
                <button type="submit" name="action" value="buy_now"
                        class="w-full py-2.5 px-4 rounded-lg bg-amber-600 text-white font-semibold text-sm hover:bg-amber-700">
                    Langsung Beli
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
