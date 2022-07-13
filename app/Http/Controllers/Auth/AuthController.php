<?php

namespace App\Http\Controllers\Auth;

use App\Escuela;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use App\User;
use Auth;
use Illuminate\Support\Facades\Session;
use App\Alumno;
use Symfony\Component\HttpFoundation\Request;
use Validator;
use Redirect;
use App\Http\Controllers\Controller;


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
    public function showLoginForm()
    {
        return view('auth.login');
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
            $usuario = Alumno::where('alumno', $request->get('usuario'))->where('password', $request->get('password'))->first();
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
            return redirect('/');
        }
        Session::flash('message', 'Credenciales incorrectas');
/*
        DB::connection('sqlsrv')->table('audit.usuario_ingresos')->create([
'usuario_id' => 
'usuario_type' => 
'ip' => 
'cookie' => 
'nombre_usuario' => 
'cliente' => 
        ]);
*/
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

}
