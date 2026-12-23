<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(trim($credentials['email']));
        $key = 'admin-login|'.Str::transliterate($email).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Too many admin login attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $authenticated = Auth::attempt([
            'email' => $email,
            'password' => $credentials['password'],
            'is_admin' => true,
        ], false);

        if (! $authenticated) {
            RateLimiter::hit($key, 120);

            Log::warning('Failed admin login attempt', [
                'email_hash' => hash('sha256', $email),
                'ip' => $request->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our admin records.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard.analytics'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
