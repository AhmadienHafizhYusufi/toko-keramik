<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function edit(): View
    {
        return view('profile.location', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $lat = round((float) $validated['latitude'], 7);
        $lng = round((float) $validated['longitude'], 7);

        Auth::user()->update([
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'latitude' => $lat,
            'longitude' => $lng,
            'gmaps_url' => "https://www.google.com/maps?q={$lat},{$lng}",
        ]);

        return redirect()->intended(route('home'))
            ->with('success', 'Lokasi pengiriman berhasil disimpan! Anda sekarang dapat melanjutkan pembelian.');
    }
}
