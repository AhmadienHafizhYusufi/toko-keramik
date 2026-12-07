@extends('layouts.app')

@section('title', 'Katalog Keramik & Material Bangunan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Katalog Keramik & Material Bangunan</h1>
    <p class="text-sm text-slate-600 mt-1">Pilih keramik, granite tile, semen, dan cat berkualitas untuk proyek Anda.</p>
</div>

<div class="flex flex-wrap gap-2 mb-6">
    @foreach($categories as $key => $label)
        <a href="{{ route('home', array_filter(['category' => $key, 'q' => $search])) }}"
           class="px-3.5 py-1.5 rounded-full text-sm font-medium border transition {{ $category === $key ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

@if($products->isEmpty())
    <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
        Produk tidak ditemukan. Coba kata kunci atau kategori lain.
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($products as $product)
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                <div class="h-44 bg-gradient-to-br from-slate-100 to-amber-50 flex items-center justify-center p-4">
                    <div class="text-center">
                        <span class="inline-block px-2.5 py-1 text-xs font-semibold rounded bg-white/80 text-amber-800 border border-amber-200 mb-2">
                            {{ strtoupper(str_replace('_', ' ', $product->category)) }}
                        </span>
                        <p class="text-xs text-slate-500">{{ $product->specs['ukuran'] ?? ($product->specs['berat_kg'] . ' Kg' ?? '') }}</p>
                    </div>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <h2 class="font-semibold text-slate-900 text-base leading-snug">{{ $product->name }}</h2>
                        <p class="text-amber-700 font-bold text-lg mt-2">
                            {{ $product->formattedPrice() }} <span class="text-xs font-normal text-slate-500">/ {{ $product->unit }}</span>
                        </p>
                        @if(isset($product->specs['m2_per_dus']))
                            <p class="text-xs text-slate-500 mt-0.5">Luas: {{ $product->specs['m2_per_dus'] }} m² / {{ $product->unit }}</p>
                        @endif
                        <p class="text-xs text-slate-500 mt-1">Stok tersedia: {{ $product->stock }} {{ $product->unit }}</p>
                    </div>
                    <a href="{{ route('products.show', $product->slug) }}"
                       class="mt-4 block text-center w-full py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
                        Lihat Detail
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
