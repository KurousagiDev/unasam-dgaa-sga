<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorSetupController extends Controller
{
    public function showSetup()
    {
        $user = $this->currentUser();
        if (!$user) return redirect('/home');

        $google2fa = new Google2FA();

        // Si ya tiene secret, úsalo; si no, genera uno temporal en sesión
        if (!empty($user->two_factor_secret)) {
            $secret = Crypt::decrypt($user->two_factor_secret);
        } else {
            $secret = session('2fa_setup_secret');
            if (!$secret) {
                $secret = $google2fa->generateSecretKey();
                session(['2fa_setup_secret' => $secret]);
            }
        }

        $issuer = config('app.name', 'MiSistema');
        $emailOrId = property_exists($user, 'email') && $user->email ? $user->email : ('user-'.$user->id);

        $qrUrl = $google2fa->getQRCodeUrl($issuer, $emailOrId, $secret);

        return view('security.2fa_setup', [
            'user' => $user,
            'enabled' => !empty($user->two_factor_enabled),
            'qrUrl' => $qrUrl,
            'secret' => $secret, // por si quieres mostrarlo como fallback manual
        ]);
    }

    public function enable(Request $request)
    {
        $this->validate($request, [
            'code' => 'required|digits:6',
        ]);

        $user = $this->currentUser();
        if (!$user) return redirect('/home');

        $google2fa = new Google2FA();

        $secret = session('2fa_setup_secret');
        if (!$secret && !empty($user->two_factor_secret)) {
            $secret = Crypt::decrypt($user->two_factor_secret);
        }

        if (!$secret) {
            return redirect()->back()->withErrors(['code' => 'No se encontró el secret de configuración.']);
        }

        $valid = $google2fa->verifyKey($secret, $request->input('code'), 1);
        if (!$valid) {
            return redirect()->back()->withErrors(['code' => 'Código inválido.']);
        }

        $user->two_factor_secret = Crypt::encrypt($secret);
        $user->two_factor_enabled = 1;
        $user->save();

        session()->forget('2fa_setup_secret');

        // Al activar, fuerza challenge en próxima navegación si quieres:
        session(['2fa_passed' => false]);

        return redirect()->back()->with('status', '2FA activado.');
    }

    public function disable(Request $request)
    {
        $user = $this->currentUser();
        if (!$user) return redirect('/home');

        // Si quieres, pide contraseña actual; aquí lo dejamos simple:
        $user->two_factor_enabled = 0;
        $user->two_factor_secret = null;
        $user->save();

        session(['2fa_passed' => true]);
        session()->forget('2fa_setup_secret');

        return redirect()->back()->with('status', '2FA desactivado.');
    }

    private function currentUser()
    {
        $guard = session('2fa_guard');
        return $guard ? Auth::guard($guard)->user() : Auth::user();
    }
}