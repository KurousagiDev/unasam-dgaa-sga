<?php

namespace App\Http\Controllers;

use App\Services\TrustedDeviceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    /**
     * Centro de información y gestión 2FA: vinculación, estado y dispositivo confiable.
     */
    public function registerDevice(Request $request)
    {
        $user = user();
        if (!$user) {
            return redirect('/login');
        }

        $setup = app(TwoFactorSetupController::class)->getSetupViewData();
        if (!$setup) {
            return redirect('/home');
        }

        $twoFactorEnabled = !empty($user->two_factor_enabled) && !empty($user->two_factor_secret);

        $svc     = app(TrustedDeviceService::class);
        $devices = $twoFactorEnabled ? $svc->listForUser($user, $request) : collect();

        return view('auth.2fa_register_device', array_merge($setup, [
            'twoFactorEnabled'  => $twoFactorEnabled,
            'trustedDeviceDays' => TrustedDeviceService::DAYS,
            'devices'           => $devices,
        ]));
    }

    public function revokeDevice(Request $request, $id)
    {
        $user = user();
        if (!$user) {
            return redirect('/login');
        }

        $svc     = app(TrustedDeviceService::class);
        $revoked = $svc->revoke($user, $id);

        // Si revocó el dispositivo actual, limpiar la cookie y la sesión
        if ($revoked) {
            $token = $request->cookie(TrustedDeviceService::COOKIE);
            if ($token && hash('sha256', $token) === $this->hashFromId($id)) {
                session(['2fa_passed' => false]);
                return redirect()
                    ->route('2fa.register-device')
                    ->with('status', 'Dispositivo revocado.')
                    ->withCookie($svc->forgetCookie());
            }
        }

        return redirect()
            ->route('2fa.register-device')
            ->with('status', $revoked ? 'Dispositivo revocado.' : 'No se encontró el dispositivo.');
    }

    public function revokeAllDevices(Request $request)
    {
        $user = user();
        if (!$user) {
            return redirect('/login');
        }

        $keepCurrent = (bool) $request->input('keep_current', false);
        $svc = app(TrustedDeviceService::class);
        $svc->revokeAll($user, $request, $keepCurrent);

        $response = redirect()
            ->route('2fa.register-device')
            ->with('status', 'Todos los dispositivos de confianza han sido revocados.');

        if (!$keepCurrent) {
            session(['2fa_passed' => false]);
            $response = $response->withCookie($svc->forgetCookie());
        }

        return $response;
    }

    /**
     * Obtiene el token_hash del registro para comparar con la cookie actual.
     */
    private function hashFromId($id)
    {
        $row = \Illuminate\Support\Facades\DB::table('trusted_devices')->find($id);
        return $row ? $row->token_hash : null;
    }

    public function storeTrustedDevice(Request $request)
    {
        $this->validate($request, [
            'code_trust' => 'required|digits:6',
        ]);

        $g = guard();
        if (!$g || !Auth::guard($g)->check()) {
            return redirect('/login');
        }

        $user = Auth::guard($g)->user();
        if (!$user || empty($user->two_factor_enabled) || empty($user->two_factor_secret)) {
            return redirect()
                ->route('2fa.register-device')
                ->withErrors(['code_trust' => 'Debe tener 2FA activado para registrar un dispositivo.']);
        }

        $secret = Crypt::decrypt($user->two_factor_secret);

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($secret, $request->input('code_trust'), 1);

        if (!$valid) {
            return back()->withErrors(['code_trust' => 'Código inválido.']);
        }

        session(['2fa_passed' => true]);

        $cookie = app(TrustedDeviceService::class)->trust($user, $request);

        return redirect()
            ->route('2fa.register-device')
            ->with('status', 'Este dispositivo quedó registrado como confiable por '.TrustedDeviceService::DAYS.' días.')
            ->withCookie($cookie);
    }

    public function showChallenge()
    {
        $user = user();
        if (!$user) {
            return redirect('/login');
        }
        // Si ya pasó 2FA o no lo tiene habilitado, no hay nada que hacer aquí
        if (session('2fa_passed') === true) {
            return redirect()->intended('/');
        }

        return view('auth.2fa_challenge');
    }

    public function verifyChallenge(Request $request)
    {
        $this->validate($request, [
            'code'            => 'required|digits:6',
            'remember_device' => 'sometimes|boolean',
        ]);

        $user = user();
        if (!$user) {
            return redirect('/login');
        }

        // Sin 2FA activo no debería llegar aquí, pero si ocurre, dejar pasar
        if (empty($user->two_factor_enabled) || empty($user->two_factor_secret)) {
            session(['2fa_passed' => true]);
            return redirect()->intended('/');
        }

        $secret = Crypt::decrypt($user->two_factor_secret);

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($secret, $request->input('code'), 1);

        if (!$valid) {
            return back()->withErrors(['code' => 'Código inválido. Verifique la hora de su dispositivo.']);
        }

        session(['2fa_passed' => true]);

        if ((int) $request->input('remember_device', 0) === 1) {
            $cookie = app(TrustedDeviceService::class)->trust($user, $request);
            return redirect()->intended('/')->withCookie($cookie);
        }

        return redirect()->intended('/');
    }
}