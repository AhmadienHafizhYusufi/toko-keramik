<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login', [
            'googleConfigured' => filled(config('services.google.client_id')),
        ]);
    }

    public function redirectToGoogle(): RedirectResponse
    {
        if (blank(config('services.google.client_id'))) {
            return redirect()->route('login')->with('error', 'Google OAuth belum dikonfigurasi di .env. Gunakan Login Demo untuk pengujian lokal.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'avatar_url' => $googleUser->getAvatar(),
                    'email_verified_at' => now(),
                ]
            );

            Auth::login($user, true);

            return redirect()->intended(route('home'));
        } catch (\Throwable $e) {
            return redirect()->route('login')->with('error', 'Gagal login dengan Google. Silakan coba lagi.');
        }
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        abort_unless(app()->environment('local', 'testing'), 403);

        $email = $request->input('role') === 'admin'
            ? 'admin@tokokeramik.test'
            : 'pembeli@tokokeramik.test';

        $user = User::where('email', $email)->firstOrFail();
        Auth::login($user, true);

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
