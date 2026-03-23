<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TrustedDeviceService
{
    const COOKIE = 'trusted_device';
    const DAYS = 30; // Ajusta si quieres

    public function isTrusted($user, Request $request)
    {
        $token = $request->cookie(self::COOKIE);
        if (!$token) return false;

        $hash = hash('sha256', $token);

        return DB::table('trusted_devices')
            ->where('user_id', $user->id)
            ->where('token_hash', $hash)
            ->where('expires_at', '>', Carbon::now())
            ->exists();
    }

    public function trust($user, Request $request)
    {
        $token = Str::random(64);
        $hash  = hash('sha256', $token);

        DB::table('trusted_devices')->insert([
            'user_id'     => $user->id,
            'token_hash'  => $hash,
            'expires_at'  => Carbon::now()->addDays(self::DAYS),
            'ip'          => $request->ip(),
            'user_agent'  => substr((string) $request->header('User-Agent'), 0, 255),
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);

        // Laravel encripta cookies por defecto (grupo web)
        return cookie(self::COOKIE, $token, self::DAYS * 24 * 60);
    }

    /**
     * Todos los dispositivos activos (no expirados) del usuario, ordenados por más reciente.
     * Marca cuál corresponde a la cookie actual.
     */
    public function listForUser($user, Request $request)
    {
        $currentHash = null;
        $token = $request->cookie(self::COOKIE);
        if ($token) {
            $currentHash = hash('sha256', $token);
        }

        $rows = collect(DB::table('trusted_devices')
            ->where('user_id', $user->id)
            ->where('expires_at', '>', Carbon::now())
            ->orderBy('created_at', 'desc')
            ->get());

        return $rows->map(function ($row) use ($currentHash) {
            $row->is_current = ($currentHash && $row->token_hash === $currentHash);
            $row->device_label = $this->parseUserAgent($row->user_agent);
            return $row;
        });
    }

    /**
     * Revoca un dispositivo concreto del usuario. Devuelve true si se eliminó.
     */
    public function revoke($user, $id)
    {
        return DB::table('trusted_devices')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->delete() > 0;
    }

    /**
     * Revoca todos los dispositivos del usuario excepto el actual (si $keepCurrent = true).
     */
    public function revokeAll($user, Request $request, $keepCurrent = false)
    {
        $query = DB::table('trusted_devices')->where('user_id', $user->id);

        if ($keepCurrent) {
            $token = $request->cookie(self::COOKIE);
            if ($token) {
                $query->where('token_hash', '!=', hash('sha256', $token));
            }
        }

        return $query->delete();
    }

    public function forgetCookie()
    {
        return cookie()->forget(self::COOKIE);
    }

    private function parseUserAgent($ua)
    {
        if (!$ua) return 'Dispositivo desconocido';

        $browser = 'Navegador desconocido';
        $os      = '';

        // Navegador
        if (str_contains($ua, 'Edg/') || str_contains($ua, 'Edge/')) {
            $browser = 'Microsoft Edge';
        } elseif (str_contains($ua, 'OPR/') || str_contains($ua, 'Opera/')) {
            $browser = 'Opera';
        } elseif (str_contains($ua, 'Chrome/') && !str_contains($ua, 'Chromium/')) {
            $browser = 'Chrome';
        } elseif (str_contains($ua, 'Firefox/')) {
            $browser = 'Firefox';
        } elseif (str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/')) {
            $browser = 'Safari';
        }

        // Sistema operativo
        if (str_contains($ua, 'Windows NT')) {
            $os = 'Windows';
        } elseif (str_contains($ua, 'Macintosh') || str_contains($ua, 'Mac OS X')) {
            $os = 'macOS';
        } elseif (str_contains($ua, 'Android')) {
            $os = 'Android';
        } elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) {
            $os = 'iOS';
        } elseif (str_contains($ua, 'Linux')) {
            $os = 'Linux';
        }

        return $os ? "$browser · $os" : $browser;
    }
}
