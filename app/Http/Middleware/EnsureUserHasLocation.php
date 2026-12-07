<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasLocation
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && !$user->hasLocation()) {
            if ($request->isMethod('GET')) {
                session(['url.intended' => $request->fullUrl()]);
            }

            return redirect()->route('profile.edit')
                ->with('error', 'Silakan lengkapi profil dan lokasi tempat tinggal / pengiriman Anda di peta terlebih dahulu sebelum membeli barang.');
        }

        return $next($request);
    }
}
