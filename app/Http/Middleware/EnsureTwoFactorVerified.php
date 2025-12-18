<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->requires2FA()) {
            if (!$user->two_factor_confirmed_at) {
                return redirect()->route('auth.2fa.setup');
            }

            if (session('2fa_pending')) {
                return redirect()->route('auth.2fa.verify');
            }
        }

        return $next($request);
    }
}
