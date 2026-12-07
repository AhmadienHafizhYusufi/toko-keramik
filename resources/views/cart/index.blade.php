@extends('layouts.app')

@section('title', 'Keranjang Belanja - TokoKeramik')

@section('content')
<h1 class="text-2xl font-bold text-slate-900 mb-5">Keranjang Belanja</h1>

@if($items->isEmpty())
    <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
        <p class="text-slate-600 mb-4">Keranjang belanja Anda masih kosong.</p>
        <a href="{{ route('home') }}" class="inline-block px-5 py-2 rounded-lg bg-amber-600 text-white text-sm font-semibold hover:bg-amber-700">
            Mulai Belanja Keramik
        </a>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-3">
            @foreach($items as $item)
                <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <a href="{{ route('products.show', $item->product->slug) }}" class="font-semibold text-slate-900 hover:underline">
                            {{ $item->product->name }}
                        </a>
                        <p class="text-sm text-amber-700 font-medium mt-0.5">
                            {{ $item->product->formattedPrice() }} / {{ $item->product->unit }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                   class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-sm text-center">
                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-medium">
                                Update
                            </button>
                        </form>
                        <form action="{{ route('cart.destroy', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
            <h2 class="font-bold text-slate-900 mb-3">Ringkasan Belanja</h2>
            <div class="flex justify-between text-sm text-slate-600 mb-4">
                <span>Subtotal Produk</span>
                <span class="font-bold text-slate-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('checkout.index') }}"
               class="block w-full text-center py-2.5 rounded-lg bg-amber-600 text-white font-semibold text-sm hover:bg-amber-700">
                Lanjut ke Checkout
            </a>
        </div>
    </div>
@endif
@endsection
