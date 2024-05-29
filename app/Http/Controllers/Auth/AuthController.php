<?php

namespace App\Http\Controllers\Auth;

use App\Escuela;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use App\User;
use Auth;
use Illuminate\Support\Facades\Session;
use App\Alumno;
use Validator;
use Redirect;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DB;
use Http;
use Illuminate\Http\Request;
use Faker\Provider\Uuid;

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
        if($request->cookie('laravel_device')){
            return view('auth.login');
        }
        return response(view('auth.login'))->withCookie(cookie()->forever('laravel_device', Uuid::uuid()));
    }
    public function showLoginForm2(Request $request)
    {
        if($request->cookie('laravel_device')){
            return view('auth.login2');
        }
        return response(view('auth.login2'))->withCookie(cookie()->forever('laravel_device', Uuid::uuid()));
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
        if ($request->get('tipoUsuario') == 1) {
            $auth = auth()->guard('alumno');
            Session::put('guard', 'alumno');
            $usuario = Alumno::where('puede_ingresar_al_sga', 1)->where('password', $request->get('password'))
            ->where(function($q) use ($request){
                return $q->where('alumno', $request->get('usuario'))->orWhere('codigo_alternativo', $request->get('usuario'));
            })->first();
        } elseif ($request->get('tipoUsuario') == 2) {
            $auth = auth()->guard('docente');
            Session::put('guard', 'docente');
            $usuario = Trabajador::where('Dni', $request->get('usuario'))->where('Password', $request->get('password'))->first();
        } else {
            $auth = auth()->guard('admin');
            Auth::guard('admin');
            Session::put('guard', 'admin');
            $usuario = User::where('activo', 1)->where('username', $request->get('usuario'))->where('password', $request->get('password'))->first();
        }
        if (!is_null($usuario)) {
            $auth->login($usuario, $request->get('remember') == 1);

            DB::connection('sqlsrv')->table('audit.usuario_ingresos')->insert([
                'usuario_id' => $usuario->getId(),
                'usuario_type' => get_class($usuario),
                'ip' => $request->ip(),
                'cookie' => $request->cookie('laravel_device') ?: 'Not set',
                'nombre_usuario' => $usuario->getName(),
                'cliente' => $request->header('User-Agent'),
                'created_at' => Carbon::now()->toDateTimeString()
            ]);

            return redirect('/');
        }
        Session::flash('message', 'Credenciales incorrectas');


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
        $response = Http::asForm()->post(url(env('AUTH_URL') . '/oauth/token'), [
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
        }
        dd($response->object());
        //TODO: Registrar al usuario
    }

}
