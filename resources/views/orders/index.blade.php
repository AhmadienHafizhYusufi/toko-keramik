@extends('layouts.app')

@section('title', 'Pesanan Saya - TokoKeramik')

@section('content')
<h1 class="text-2xl font-bold text-slate-900 mb-5">Pesanan Saya</h1>

@if($orders->isEmpty())
    <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
        Belum ada pesanan. <a href="{{ route('home') }}" class="text-amber-700 font-semibold hover:underline">Belanja sekarang</a>.
    </div>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
            <a href="{{ route('orders.show', $order->order_number) }}"
               class="block bg-white rounded-xl border border-slate-200 p-5 hover:border-amber-400 transition">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <span class="font-bold text-slate-900">{{ $order->order_number }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                        {{ $order->status }}
                    </span>
                </div>
                <p class="text-sm text-slate-600">
                    {{ $order->items->count() }} jenis barang &bull; Total:
                    <strong class="text-slate-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </p>
                <p class="text-xs text-slate-400 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </a>
        @endforeach
    </div>
@endif
@endsection
