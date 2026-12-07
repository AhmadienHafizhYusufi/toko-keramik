@extends('layouts.app')

@section('title', 'Profil & Lokasi Pengiriman - TokoKeramik')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        @if($user->avatar_url)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-14 h-14 rounded-full border border-slate-200 object-cover">
        @else
            <div class="w-14 h-14 rounded-full bg-amber-100 text-amber-700 font-bold text-xl flex items-center justify-center border border-amber-200">
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
        @endif
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Profil Saya</h1>
            <p class="text-sm text-slate-600">
                Kelola informasi akun dan titik lokasi pengiriman Anda.
            </p>
        </div>
    </div>

    <form action="{{ route('profile.update') }}" method="POST"
          x-data="locationPicker({
              lat: {{ old('latitude', $user->latitude ?? -6.2088) }},
              lng: {{ old('longitude', $user->longitude ?? 106.8456) }},
          })"
          class="space-y-6">
        @csrf

        {{-- Bagian 1: Informasi Akun --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Informasi Pribadi</h2>

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       placeholder="Masukkan nama lengkap Anda"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:border-amber-500">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">No. Handphone / WhatsApp</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                       placeholder="Contoh: 081234567890"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:border-amber-500">
                @error('phone')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">E-mail</label>
                @if(filled($user->google_id))
                    <input id="email" type="email" value="{{ $user->email }}" readonly
                           class="w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500 cursor-not-allowed">
                    <p class="text-xs text-slate-500 mt-1">Email terhubung dengan akun Google Anda dan tidak dapat diubah.</p>
                @else
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                           placeholder="nama@email.com"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:border-amber-500">
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                @endif
            </div>
        </div>

        {{-- Bagian 2: Lokasi Pengiriman --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">Lokasi Pengiriman</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Tentukan titik lokasi pengiriman yang akurat agar armada toko mudah menemukan alamat Anda.
                </p>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-slate-800">Pin Lokasi di Peta / Google Maps</span>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="useCurrentGPS()"
                                class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800">
                            Gunakan GPS Saya
                        </button>
                        <a :href="'https://www.google.com/maps?q=' + lat + ',' + lng" target="_blank"
                           class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-medium hover:bg-blue-100">
                            Cek Titik di Google Maps &nearr;
                        </a>
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-slate-500 mb-1">Atau tempel link / koordinat dari Google Maps (contoh: https://www.google.com/maps/@-6.2088,106.8456,17z):</label>
                    <div class="flex gap-2">
                        <input type="text" x-model="gmapsPaste" placeholder="Tempel link Google Maps di sini..."
                               class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:outline-none focus:border-amber-500">
                        <button type="button" @click="parseGoogleMapsLink()"
                                class="px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 text-xs font-semibold hover:bg-amber-200">
                            Ambil Koordinat
                        </button>
                    </div>
                    <p x-show="parseMessage" x-text="parseMessage" class="text-xs mt-1 text-amber-700"></p>
                </div>

                <div id="map" class="w-full h-72 rounded-lg border border-slate-300 z-10"></div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="block text-slate-500 mb-1">Latitude</label>
                        <input type="text" name="latitude" x-model="lat" readonly
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-slate-700">
                    </div>
                    <div>
                        <label class="block text-slate-500 mb-1">Longitude</label>
                        <input type="text" name="longitude" x-model="lng" readonly
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-slate-700">
                    </div>
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Detail Alamat Lengkap & Patokan</label>
                <textarea id="address" name="address" rows="3" required
                          placeholder="Contoh: Jl. Merdeka No. 45, RT 02/RW 05, Kebayoran Baru, Jakarta Selatan (Pagar hitam sebelah masjid)"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:border-amber-500">{{ old('address', $user->address) }}</textarea>
                @error('address')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-lg bg-amber-600 text-white font-semibold text-sm hover:bg-amber-700">
            Simpan Profil & Lokasi
        </button>
    </form>
</div>

<script>
function locationPicker(initial) {
    return {
        lat: Number(initial.lat).toFixed(7),
        lng: Number(initial.lng).toFixed(7),
        gmapsPaste: '',
        parseMessage: '',
        map: null,
        marker: null,

        init() {
            this.$nextTick(() => {
                this.map = L.map('map').setView([this.lat, this.lng], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(this.map);

                this.marker = L.marker([this.lat, this.lng], { draggable: true }).addTo(this.map);

                this.marker.on('dragend', (e) => {
                    const pos = e.target.getLatLng();
                    this.setCoords(pos.lat, pos.lng);
                });

                this.map.on('click', (e) => {
                    this.setCoords(e.latlng.lat, e.latlng.lng);
                });
            });
        },

        setCoords(lat, lng) {
            this.lat = Number(lat).toFixed(7);
            this.lng = Number(lng).toFixed(7);
            if (this.marker) this.marker.setLatLng([this.lat, this.lng]);
            if (this.map) this.map.panTo([this.lat, this.lng]);
        },

        useCurrentGPS() {
            if (!navigator.geolocation) {
                this.parseMessage = 'Browser Anda tidak mendukung GPS.';
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.setCoords(pos.coords.latitude, pos.coords.longitude);
                    this.parseMessage = 'Titik GPS berhasil diambil. Geser pin jika perlu penyesuaian.';
                },
                () => {
                    this.parseMessage = 'Izin lokasi ditolak. Silakan klik langsung pada peta atau tempel link Google Maps.';
                }
            );
        },

        parseGoogleMapsLink() {
            const match = this.gmapsPaste.match(/(-?\d{1,2}\.\d+)[,\s]+(-?\d{1,3}\.\d+)/);
            if (match) {
                this.setCoords(match[1], match[2]);
                this.parseMessage = 'Koordinat berhasil diambil dari link Google Maps!';
            } else {
                this.parseMessage = 'Koordinat tidak ditemukan di link tersebut. Pastikan link mengandung angka latitude,longitude.';
            }
        }
    };
}
</script>
@endsection
