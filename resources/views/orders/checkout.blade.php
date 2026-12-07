@extends('layouts.app')

@section('title', 'Checkout Pesanan - TokoKeramik')

@section('content')
<h1 class="text-2xl font-bold text-slate-900 mb-6">Checkout Pesanan</h1>

<form action="{{ route('checkout.store') }}" method="POST"
      x-data="{
          method: 'armada_toko',
          subtotal: {{ $subtotal }},
          get shipping() { return this.method === 'armada_toko' ? 100000 : 0; },
          formatRupiah(n) { return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
      }"
      class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf

    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-slate-900">1. Alamat & Titik Pengiriman</h2>
                <a href="{{ route('location.edit') }}" class="text-xs text-amber-700 font-semibold hover:underline">
                    Ubah Titik di Peta
                </a>
            </div>
            @if($user->gmaps_url)
                <p class="text-xs text-slate-600 mb-2">
                    Titik Peta: <span class="font-mono">{{ $user->latitude }}, {{ $user->longitude }}</span>
                    &bull; <a href="{{ $user->gmaps_url }}" target="_blank" class="text-blue-600 hover:underline">Lihat di Google Maps &nearr;</a>
                </p>
            @endif
            <textarea name="shipping_address" rows="3" required
                      placeholder="Masukkan alamat lengkap proyek / rumah (Jalan, RT/RW, Kecamatan, Kota, Patokan)"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:border-amber-500">{{ old('shipping_address', $user->address) }}</textarea>
            @error('shipping_address')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h2 class="font-bold text-slate-900 mb-3">2. Metode Pengiriman</h2>
            <div class="space-y-2.5 text-sm">
                <label class="flex items-center justify-between p-3 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                    <span class="flex items-center gap-2.5">
                        <input type="radio" name="shipping_method" value="armada_toko" x-model="method">
                        <span><strong>Armada Toko (Truk / Pickup)</strong> — Aman untuk keramik & semen</span>
                    </span>
                    <span class="font-semibold text-slate-800">Rp 100.000</span>
                </label>
                <label class="flex items-center justify-between p-3 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                    <span class="flex items-center gap-2.5">
                        <input type="radio" name="shipping_method" value="ambil_sendiri" x-model="method">
                        <span><strong>Ambil Sendiri di Toko / Gudang</strong></span>
                    </span>
                    <span class="font-semibold text-emerald-700">Gratis</span>
                </label>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Ringkasan Tagihan</h2>
        <div class="space-y-2 text-sm border-b border-slate-200 pb-3 mb-3">
            @foreach($items as $item)
                <div class="flex justify-between text-slate-600">
                    <span>{{ $item->product->name }} ({{ $item->quantity }} {{ $item->product->unit }})</span>
                    <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
        <div class="space-y-1.5 text-sm mb-4">
            <div class="flex justify-between text-slate-600">
                <span>Subtotal</span>
                <span x-text="formatRupiah(subtotal)"></span>
            </div>
            <div class="flex justify-between text-slate-600">
                <span>Ongkos Kirim</span>
                <span x-text="formatRupiah(shipping)"></span>
            </div>
            <div class="flex justify-between text-base font-bold text-slate-900 pt-2 border-t border-slate-200">
                <span>Total Tagihan</span>
                <span class="text-amber-700" x-text="formatRupiah(subtotal + shipping)"></span>
            </div>
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-amber-600 text-white font-semibold text-sm hover:bg-amber-700">
            Buat Pesanan & Bayar
        </button>
    </div>
</form>
@endsection
