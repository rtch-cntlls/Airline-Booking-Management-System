<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthLoginController extends Controller
{
    public function showLogin()
    {
        return view('client.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower($credentials['email']);
        $this->ensureIsNotRateLimited($request, $email, 'client-login');

        if (! Auth::attempt([
            'email' => $email,
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey($request, $email, 'client-login'), 60);

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey($request, $email, 'client-login'));
        $request->session()->regenerate();

        $user = $request->user();

        if ($user->is_admin) {
            return redirect()->intended(route('admin.dashboard.analytics'));
        }

        return redirect()->intended(route('client.home'));
    }

    public function showRegister()
    {
        return view('client.auth.register');
    }

   public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers()->uncompromised()],
        ]);

        try {
            $user = DB::transaction(function () use ($validated) {
                return User::create([
                    'name' => trim($validated['name']),
                    'email' => Str::lower($validated['email']),
                    'password' => Hash::make($validated['password']),
                    'is_admin' => false,
                    'role_id' => null,
                ]);
            });

            event(new Registered($user));

            $request->session()->regenerate();

            return redirect()->route('login')
                ->with('success', 'Account created! Please sign in to continue.');
        } catch (\Throwable $e) {
            Log::error('User registration failed', [
                'email_hash' => hash('sha256', Str::lower($validated['email'])),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['register_error' => 'Registration failed. Please try again.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('client.home');
    }

    private function throttleKey(Request $request, string $email, string $scope): string
    {
        return $scope.'|'.Str::transliterate($email).'|'.$request->ip();
    }

    private function ensureIsNotRateLimited(Request $request, string $email, string $scope): void
    {
        $key = $this->throttleKey($request, $email, $scope);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
        ]);
    }
}
