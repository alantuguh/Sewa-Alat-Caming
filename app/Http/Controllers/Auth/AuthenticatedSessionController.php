<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        if ($user && $user->two_factor_enabled) {
            $remember = $request->boolean('remember');

            Auth::logout();

            $request->session()->put('two_factor.user_id', $user->id);
            $request->session()->put('two_factor.remember', $remember);
            $request->session()->regenerate();

            return redirect()->route('login.two-factor');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function twoFactorCreate(): View|RedirectResponse
    {
        if (! auth()->check() && ! session('two_factor.user_id')) {
            return redirect()->route('login');
        }

        if (auth()->check()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $user = User::query()->find(session('two_factor.user_id'));

        if (! $user || ! $user->two_factor_enabled) {
            session()->forget(['two_factor.user_id', 'two_factor.remember']);

            return redirect()->route('login')->with('error', 'Sesi kedaluwarsa. Silakan masuk ulang.');
        }

        return view('auth.two-factor', ['email' => $user->email]);
    }

    public function twoFactorStore(Request $request, TwoFactorService $service): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6', 'regex:/^\d{6}$/'],
        ], [
            'code.regex' => 'Kode harus 6 digit angka.',
        ]);

        $userId = session('two_factor.user_id');

        if (! $userId) {
            return redirect()->route('login')->with('error', 'Sesi kedaluwarsa. Silakan masuk ulang.');
        }

        $user = User::query()->findOrFail($userId);
        $secret = $service->decryptSecret($user->two_factor_secret);

        if (! $secret || ! $service->verify($secret, $request->input('code'))) {
            throw ValidationException::withMessages([
                'code' => 'Kode tidak valid. Coba kode terbaru dari aplikasi authenticator.',
            ]);
        }

        $remember = (bool) session('two_factor.remember');

        session()->forget(['two_factor.user_id', 'two_factor.remember']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
