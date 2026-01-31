<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttachAuthToSession
{
    private $guards = ['admin', 'alumno', 'docente'];

    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if (config('session.driver') !== 'database') {
            return $response;
        }

        $sessionId = $request->session()->getId();
        if (!$sessionId) {
            return $response;
        }

        foreach ($this->guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $userId = (string) Auth::guard($guard)->user()->getId();
      
                $update = [
                    'user_id' => $userId,
                    'user_id2' => $userId,
                    'guard'   => $guard, // si agregaste la columna
                ];

                DB::table(config('session.table', 'sessions'))
                    ->where('id', $sessionId)
                    ->update($update);

                break;
            }
        }

        return $response;
    }
}
