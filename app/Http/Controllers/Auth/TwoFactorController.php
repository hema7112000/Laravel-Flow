<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function showSetupForm()
    {
        $user = Auth::user();

        if ($user->two_factor_confirmed_at) {
            return redirect()->route($user->getDashboardRoute());
        }

        $secret = $this->google2fa->generateSecretKey();
        session(['2fa_secret' => $secret]);

        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        return view('auth.2fa-setup', [
            'secret' => $secret,
            'qrCodeUrl' => $qrCodeUrl,
        ]);
    }

    public function confirmSetup(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $secret = session('2fa_secret');
        $valid = $this->google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        $user = Auth::user();
        $user->update([
            'two_factor_secret' => encrypt($secret),
            'two_factor_confirmed_at' => now(),
        ]);

        session()->forget('2fa_secret');
        session()->forget('2fa_pending');

        AuditLog::log('2fa_enabled', 'Two-factor authentication enabled', $user);

        return redirect()->route($user->getDashboardRoute())
            ->with('success', 'Two-factor authentication has been enabled.');
    }

    public function showVerifyForm()
    {
        if (!session('2fa_pending')) {
            return redirect()->route('login');
        }

        return view('auth.2fa-verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();
        $secret = decrypt($user->two_factor_secret);
        $valid = $this->google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        session()->forget('2fa_pending');

        AuditLog::log('2fa_verified', 'Two-factor authentication verified', $user);

        return redirect()->intended(route($user->getDashboardRoute()));
    }
}
