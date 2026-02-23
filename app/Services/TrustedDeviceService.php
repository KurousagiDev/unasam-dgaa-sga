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

    public function forgetCookie()
    {
        return cookie()->forget(self::COOKIE);
    }
}
