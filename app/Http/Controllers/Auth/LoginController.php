<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            AuditLog::log('login', 'User logged in successfully', $user);

            if ($user->requires2FA() && !$user->two_factor_confirmed_at) {
                return redirect()->route('auth.2fa.setup');
            }

            if ($user->requires2FA() && $user->two_factor_confirmed_at) {
                session(['2fa_pending' => true]);
                return redirect()->route('auth.2fa.verify');
            }

            return redirect()->intended(route($user->getDashboardRoute()));
        }

        throw ValidationException::withMessages([
            'email' => __('The provided credentials do not match our records.'),
        ]);
    }

    public function logout(Request $request)
    {
        AuditLog::log('logout', 'User logged out', Auth::user());

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
