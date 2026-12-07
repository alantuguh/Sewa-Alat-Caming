<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'twoFactorPending' => ! $user->two_factor_enabled && $user->two_factor_secret,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function enableTwoFactor(Request $request, TwoFactorService $service): RedirectResponse
    {
        $user = $request->user();

        if ($user->two_factor_enabled) {
            return back()->with('error', '2FA sudah aktif.');
        }

        $secret = $service->generateSecret();
        $user->forceFill([
            'two_factor_secret' => $service->encryptSecret($secret),
            'two_factor_enabled' => false,
        ])->save();

        return back()->with([
            'success' => 'Scan QR code dengan aplikasi authenticator, lalu masukkan kode 6 digit.',
            'two_factor_qr' => $service->qrCodeUrl(
                config('app.name'),
                $user->email,
                $secret,
            ),
            'two_factor_secret_display' => $secret,
        ]);
    }

    public function confirmTwoFactor(Request $request, TwoFactorService $service): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $user = $request->user();

        if (! $user->two_factor_secret) {
            return back()->with('error', 'Aktifkan 2FA dulu.');
        }

        $secret = $service->decryptSecret($user->two_factor_secret);

        if (! $service->verify($secret, $request->input('code'))) {
            throw ValidationException::withMessages([
                'code' => ['Kode tidak valid. Coba kode terbaru dari aplikasi authenticator.'],
            ]);
        }

        $user->forceFill(['two_factor_enabled' => true])->save();

        return back()->with('success', 'Verifikasi dua langkah (2FA) sudah aktif.');
    }

    public function disableTwoFactor(Request $request, TwoFactorService $service): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $request->user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
        ])->save();

        return back()->with('success', '2FA dinonaktifkan.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
