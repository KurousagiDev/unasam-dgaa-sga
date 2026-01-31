<?php

namespace App\Http\Controllers\Auth;

use App\Escuela;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Alumno;
use Validator;
use Redirect;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Http;
use Illuminate\Http\Request;
use Faker\Provider\Uuid;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    /**
     * Inicializar
     */
    public function __construct()
    {
        $this->middleware('guest:' . guard(), ['except' => 'logout']);
    }

    /**
     * Muestra la página de ingreso.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showLoginForm(Request $request)
    {
        if ($request->cookie('laravel_device_new')) {
            return view('auth.login');
        }
        return response(view('auth.login'))->withCookie(cookie()->forever('laravel_device_new', Uuid::uuid()));
    }
    public function showLoginForm2(Request $request)
    {
        if ($request->cookie('laravel_device_new')) {
            return view('auth.login2');
        }
        return response(view('auth.login2'))->withCookie(cookie()->forever('laravel_device_new', Uuid::uuid()));
    }

    /**
     *
     *
     * Logea al usuario dependiendo de su tipo (Alumno, Administrador).
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */

    /**
     *
     * JIC
     * @param Request $request
     * @return Redirect
     */
    public function login(Request $request)
    {
        // Implementar throttling custom
        $key = $this->throttleKey($request);
        
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
       //     return $this->sendLockoutResponse($request);
        }

        if ($request->get('tipoUsuario') == 1) {
            $auth = auth()->guard('alumno');
            Session::put('guard', 'alumno');
            $usuario = Alumno::where('puede_ingresar_al_sga', 1)
                ->where(function ($q) use ($request) {
                    return $q->where('alumno', $request->get('usuario'))/*->orWhere('codigo_alternativo', $request->get('usuario'))*/;
                })->first();
        } elseif ($request->get('tipoUsuario') == 2) {
            $auth = auth()->guard('docente');
            Session::put('guard', 'docente');
            $usuario = Trabajador::where('Dni', $request->get('usuario'))->first();
        } else {
            $auth = auth()->guard('admin');
            Auth::guard('admin');
            Session::put('guard', 'admin');
            $usuario = User::where('activo', 1)->where('username', $request->get('usuario'))->first();
        }

        
        Session::flash('usuario', $request->get('usuario'));
        Session::flash('tipoUsuario', $request->get('tipoUsuario'));
        
        if (is_null($usuario)) {
            $this->incrementLoginAttempts($request);
            Session::flash('message', 'Error. No se encontró el usuario.');
            return redirect('login');
        }
        if (!Hash::check($request->get('password'), $usuario->getPassword())) {
            $this->incrementLoginAttempts($request);
            // El hash coincide con el valor en texto plano
            Session::flash('message', 'Error. Credenciales incorrectas.');
            return redirect('login');
        }
        
        // Login exitoso - limpiar intentos
        $this->clearLoginAttempts($request);
        
        if (!is_null($usuario)) {
            $auth->login($usuario, $request->get('remember') == 1);

            DB::connection('sqlsrv')->table('audit.usuario_ingresos')->insert([
                'usuario_id' => $usuario->getId(),
                'usuario_type' => get_class($usuario),
                'ip' => $request->ip(),
                'cookie' => $request->cookie('laravel_device_new') ?: 'Not set',
                'nombre_usuario' => $usuario->getName(),
                'cliente' => $request->header('User-Agent'),
                'created_at' => Carbon::now()->toDateTimeString()
            ]);

            return redirect('/');
        }
        
        $this->incrementLoginAttempts($request);
        Session::flash('message', 'Error. No se pudo iniciar sesión.');

        return redirect('login');
    }

    /**
     * Logout
     */
    public function logout()
    {
        Auth::guard(Session::get('guard'))->logout();
        Session::flush();
        return redirect('login');
    }



    public function authLogin(Request $request)
    {
        $request->session()->put('state', $state = str_random(40));


        $query = http_build_query([
            'client_id' => env('AUTH_CLIENT_ID'),
            'redirect_uri' => url('/auth/callback'),
            'response_type' => 'code',
            'scope' => '',
            'state' => $state,
            'prompt' => 'consent',
        ]);
        return redirect(url(env('AUTH_URL') . '/oauth/authorize?' . $query));
    }

    public function authCallback(Request $request)
    {
        /*$response = Http::asForm()->post(url(env('AUTH_URL') . '/oauth/token'), [
            'grant_type' => 'authorization_code',
            'client_id' => env('AUTH_CLIENT_ID'),
            'client_secret' => env('AUTH_CLIENT_SECRET'),
            'redirect_uri' => url('/auth/callback'),
            'code' => $request->get('code')
        ]);
        if (!$response->ok()) {
            dd('Not ok');
        }

        $response = Http::withToken($response->json('access_token'))->get(url(env('AUTH_URL') . '/api/user/get'));

        if (!$response->ok()) {
            dd('Not ok');
        }*/

        
        // Definir las variables necesarias
        $authUrl = env('AUTH_URL') . '/oauth/token';
        $clientId = env('AUTH_CLIENT_ID');
        $clientSecret = env('AUTH_CLIENT_SECRET');
        $redirectUri = url('/auth/callback');
        $code = $request->get('code');

        // Configurar la solicitud curl para obtener el token
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $authUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'grant_type' => 'authorization_code',
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'code' => $code,
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($httpCode != 200) {
            dd('Not ok');
        }


        $responseData = json_decode($response, true);
        $accessToken = $responseData['access_token'];

        // Configurar la solicitud curl para obtener los datos del usuario
        $userUrl = env('AUTH_URL') . '/api/user/get';

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $userUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($httpCode != 200) {
            dd($response);
            dd('Not ok');
        }

        $usuario = json_decode($response, true);
        

       // $usuario = $response->json('sga');
        $usuario = $usuario['sga'];
        
        DB::connection('sqlsrv')->table('audit.usuario_ingresos_att')->insert([
            'usuario_id' => $usuario,
            'usuario_type' => '??',
            'ip' => $request->ip(),
            'cookie' => $request->cookie('laravel_device_new') ?: 'Not set2',
            'nombre_usuario' => '??',
            'cliente' => $request->header('User-Agent') . '--SIA',
            'created_at' => Carbon::now()->toDateTimeString()
        ]);

        sleep(5000);
        abort(500);
        return;
     /*

        $user = Trabajador::where('Dni', $usuario)->first();
        if (!!$user) {
            $this->loginUser($user, 'docente', $request);
            return redirect('/');
        }

        $user = Alumno::where('puede_ingresar_al_sga', 1)->where(function ($q) use ($usuario) {
            return $q->where('alumno', $usuario)->orWhere('codigo_alternativo', $usuario);
        })->first();
        if (!!$user) {
            $this->loginUser($user, 'alumno', $request);
            return redirect('/');
        }

        $user = User::where('activo', 1)->where('username', $usuario)->first();
        if (!!$user) {
            $this->loginUser($user, 'admin', $request);
            return redirect('/');
        }
        dd('Sin resultados para el usuario: ' . $usuario);*/
    }


    private function loginUser($usuario, $tipo, $request)
    {/*
        $auth = auth()->guard($tipo);
        Session::put('guard', $tipo);
        $auth->login($usuario, true);
*/
        DB::connection('sqlsrv')->table('audit.usuario_ingresos')->insert([
            'usuario_id' => $usuario->getId(),
            'usuario_type' => get_class($usuario),
            'ip' => $request->ip(),
            'cookie' => $request->cookie('laravel_device_new') ?: 'Not set2 SIA',
            'nombre_usuario' => $usuario->getName(),
            'cliente' => $request->header('User-Agent') . '--SIA',
            'created_at' => Carbon::now()->toDateTimeString()
        ]);
    }

    /**
     * Get the throttle key for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function throttleKey(Request $request)
    {
        return strtolower($request->input('usuario')).'|'.$request->ip();
    }

    /**
     * Determine if the user has too many failed login attempts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function hasTooManyLoginAttempts(Request $request)
    {
        return Cache::has($this->throttleKey($request));
    }

    /**
     * Increment the login attempts for the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function incrementLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);
        $attempts = Cache::get($key, 0) + 1;
        
        if ($attempts >= 5) {
            // Bloquear por 15 minutos después de 5 intentos fallidos
            Cache::put($key, $attempts, 15);
        } else {
            // Mantener el contador por 5 minutos
            Cache::put($key, $attempts, 5);
        }
    }

    /**
     * Clear the login locks for the given user credentials.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function clearLoginAttempts(Request $request)
    {
        Cache::forget($this->throttleKey($request));
    }

    /**
     * Fire an event when a lockout occurs.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function fireLockoutEvent(Request $request)
    {
        // Opcional: registrar evento de bloqueo
        \Log::warning('Usuario bloqueado por demasiados intentos de login: ', [
            'ip' => $request->ip(),
            'usuario' => $request->input('usuario'),
            'tiempo' => Carbon::now()->toDateTimeString()
        ]);
    }

    /**
     * Redirect the user after determining they are locked out.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendLockoutResponse(Request $request)
    {
        $seconds = Cache::get($this->throttleKey($request), 0) >= 5 ? 900 : 300; // 15 min o 5 min
        
        Session::flash('message', 'Demasiados intentos de login fallidos. Intente nuevamente en ' . ($seconds / 60) . ' minutos.');
        
        return redirect('login');
    }
}
