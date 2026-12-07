<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Keramik & Material Bangunan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-amber-700 shrink-0">
                <span class="bg-amber-600 text-white px-2.5 py-1 rounded-lg text-sm">TK</span>
                <span>TokoKeramik</span>
            </a>

            <form action="{{ route('home') }}" method="GET" class="flex-1 max-w-md hidden sm:flex">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari keramik, granite, semen, cat..."
                    class="w-full rounded-l-lg border border-slate-300 px-3 py-1.5 text-sm focus:outline-none focus:border-amber-500">
                <button type="submit" class="bg-amber-600 text-white px-4 py-1.5 rounded-r-lg text-sm font-medium hover:bg-amber-700">
                    Cari
                </button>
            </form>

            <nav class="flex items-center gap-3 text-sm">
                @auth
                    @php
                        $cartCount = auth()->user()->cartItems()->sum('quantity');
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-medium">
                        Keranjang
                        @if($cartCount > 0)
                            <span class="ml-1 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold text-white bg-amber-600 rounded-full">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('orders.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100 font-medium">Pesanan Saya</a>
                    <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                        <a href="{{ route('profile.edit') }}" class="px-2.5 py-1.5 rounded-lg hover:bg-slate-100 font-medium text-slate-700 flex items-center gap-1.5">
                            <span>Profil</span>
                            <span class="hidden md:inline text-slate-500 font-normal">({{ auth()->user()->name }})</span>
                            @if(!auth()->user()->hasLocation())
                                <span class="w-2 h-2 rounded-full bg-red-500" title="Lokasi belum diisi"></span>
                            @endif
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-red-600 hover:underline">Keluar</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-lg bg-amber-600 text-white font-medium hover:bg-amber-700">
                        Masuk / Daftar
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-5 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} TokoKeramik & Material Bangunan — Dasar Aplikasi Laravel
    </footer>
</body>
</html>
