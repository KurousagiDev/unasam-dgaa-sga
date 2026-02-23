<?php

namespace App\Http\Controllers;

use App\Services\TrustedDeviceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FA\Facades\Google2FA;

class TwoFactorController extends Controller
{
    public function showChallenge()
    {
        if (!Auth::guard('admin')->check()) return redirect('/login');

        // si ya pasó 2FA, no molestes
        if (session('2fa_passed') === true) return redirect()->intended('/');

        return view('auth.2fa_challenge');
    }

    public function verifyChallenge(Request $request)
    {
        $this->validate($request, [
            'code' => 'required|digits:6',
            'remember_device' => 'sometimes|boolean',
        ]);

        $user = Auth::user();
        if (!$user || !$user->two_factor_enabled) {
            session(['2fa_passed' => true]);
            return redirect()->intended('/');
        }

        $secret = Crypt::decrypt($user->two_factor_secret);

        $google2fa = new Google2FA();
        // ventana +/-1 step (30s) => tolera desfaces
        $valid = $google2fa->verifyKey($secret, $request->input('code'), 1);

        if (!$valid) {
            return back()->withErrors(['code' => 'Código inválido.']);
        }

        session(['2fa_passed' => true]);

        if ((int) $request->input('remember_device', 0) === 1) {
            $cookie = app(TrustedDeviceService::class)->trust($user, $request);
            return redirect()->intended('/')->withCookie($cookie);
        }

        return redirect()->intended('/');
    }
}