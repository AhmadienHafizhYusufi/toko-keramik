@extends('layouts.app')

@section('title', 'Masuk atau Daftar - TokoKeramik')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl border border-slate-200 p-8 mt-8 text-center">
    <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-100 text-amber-700 font-bold text-lg mb-4">
        TK
    </div>
    <h1 class="text-xl font-bold text-slate-900">Masuk atau Daftar Akun Baru</h1>
    <p class="text-sm text-slate-600 mt-1 mb-6">
        Akun Anda akan dibuat secara otomatis jika baru pertama kali masuk dengan Google.
    </p>

    <a href="{{ route('auth.google') }}"
       class="w-full inline-flex items-center justify-center gap-3 py-2.5 px-4 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 font-semibold text-sm text-slate-800 shadow-sm">
        <span class="font-bold text-blue-600">G</span>
        <span>Lanjutkan dengan Google</span>
    </a>

    @if(app()->environment('local', 'testing'))
        <div class="mt-6 pt-6 border-t border-slate-200 text-left">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3 text-center">Mode Uji Coba Lokal</p>
            @if(!$googleConfigured)
                <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-2.5 mb-3">
                    <code>GOOGLE_CLIENT_ID</code> belum diisi di <code>.env</code>. Anda dapat menggunakan akun demo di bawah untuk menguji alur belanja.
                </p>
            @endif
            <form action="{{ route('auth.demo') }}" method="POST" class="space-y-2">
                @csrf
                <button type="submit" name="role" value="customer"
                        class="w-full py-2 px-4 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
                    Masuk sebagai Pembeli Demo (Budi Santoso)
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
