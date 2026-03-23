<?php

namespace App\Http\Middleware;

use App\Services\TrustedDeviceService;
use Closure;

class RequiresTwoFactor
{
    /**
     * Rutas del flujo 2FA que siempre deben pasar sin restricción
     * para evitar bucles de redirección.
     */
    private $bypass = [
        '2fa/*',
        'logout',
        'auth/logout',
    ];

    public function handle($request, Closure $next)
    {
        $user = user();

        if (!$user || !$user->isTwoFactorRequired()) {
            return $next($request);
        }

        // Dejar pasar las rutas del propio flujo 2FA
        foreach ($this->bypass as $pattern) {
            if ($request->is($pattern)) {
                return $next($request);
            }
        }

        $hasSecret  = !empty($user->two_factor_secret);
        $hasEnabled = !empty($user->two_factor_enabled);

        // Aún no ha vinculado ninguna app: ir a registrar/vincular
        if (!$hasEnabled || !$hasSecret) {
            return redirect('/2fa/registrar');
        }
        // Ya tiene 2FA activo: comprobar si ya pasó el challenge en esta sesión
        if ($request->session()->get('2fa_passed') === true) {
            return $next($request);
        }
        // Dispositivo de confianza: omitir el challenge
        if (app(TrustedDeviceService::class)->isTrusted($user, $request)) {
            $request->session()->put('2fa_passed', true);
            return $next($request);
        }
        // Necesita pasar el challenge
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message'  => '2FA required',
                'redirect' => '/2fa/challenge',
            ], 403);
        }

        return redirect('/2fa/challenge');
    }
}
