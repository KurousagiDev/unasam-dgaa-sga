<?php

namespace App\Http\Controllers\Auth;

use App\Alumno;
use App\Trabajador;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class PasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    // use ResetsPasswords;

    /**
     * Create a new password controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:admin,alumno,docente');
    }

    public function saveFirstChange(Request $request)
    {
        $this->validate($request, [
            'password' => 'required|confirmed|min:12',
        ]);

        $datos = $request->all();
        $datos['password_cambiado'] = 1;
        user()->update($datos);
        $this->invalidarOtrasSesionesDelUsuario(user()->getId());

        return redirect('/');
    }

    public function firstChange()
    {
        if (!user()->password_cambiado) {
            return view('auth.passwords.reset');
        }

        return redirect('/');
    }
    public function firstChangeUser($usuario)
    {
        // TODO: Poner en una política de autorización
        if (!user()->administrador() && $usuario != user()->getId()) {
            return abort(403);
        }

        $admin = false;
        // Revisa si $usuario es un numero
        if (is_numeric($usuario)) {
            $admin = true;
        }

        if ($admin) {
            $user = User::where('id', '=', $usuario)->first();
            if (!!$user) {
                return view('auth.passwords.reset2', compact('user'));
            }
        }

        $user = Alumno::where('Alumno', $usuario)->first();
        if (!!$user) {
            return view('auth.passwords.reset2', compact('user'));
        }


        $user = Trabajador::where('Trabajador', $usuario)->first();


        if (!!$user) {
            return view('auth.passwords.reset2', compact('user'));
        }

        return abort(404);
    }

    public function firstChangeNewUser($usuario)
    {
        // TODO: Poner en una política de autorización
        if (!user()->administrador() && $usuario != user()->getId()) {
            return abort(403);
        }

        $admin = false;
        // Revisa si $usuario es un numero
        if (is_numeric($usuario)) {
            $admin = true;
        }

        if ($admin) {
            $user = User::where('id', '=', $usuario)->first();
            if (!!$user) {
                return view('auth.passwords.reset_first', compact('user'));
            }
        }

        $user = Alumno::where('Alumno', $usuario)->first();
        if (!!$user) {
            return view('auth.passwords.reset_first', compact('user'));
        }


        $user = Trabajador::where('Trabajador', $usuario)->first();


        if (!!$user) {
            return view('auth.passwords.reset_first', compact('user'));
        }

        return abort(404);
    }

    public function saveFirstChangeUser($usuario, Request $request)
    {
        if (!user()->administrador() && $usuario != user()->getId()) {
            return abort(403);
        }
        $this->validate($request, [
            'password' => 'required|confirmed|min:12',
        ]);

 
        $admin = false;
        // Revisa si $usuario es un numero
        if (is_numeric($usuario)) {
            $admin = true;
        }


        $datos = $request->all();
        $datos['password_cambiado'] = 1;


        $user = Alumno::where('Alumno', $usuario)->first();

        if (!!$user) {
            $password_old = $user->password;
            $password_new = bcrypt($datos['password']);
            $this->saveAudit($usuario, $request->cookie('laravel_device_new'), $request->ip(), $password_old, $password_new);
            $user->password = $password_new;
            $user->save();
            $this->invalidarOtrasSesionesDelUsuario($usuario);
            return redirect('/');
        }

        $user = Trabajador::where('Trabajador', $usuario)->first();


        if (!!$user) {
            $password_old = $user->password;
            $password_new = bcrypt($datos['password']);
            $this->saveAudit($usuario, $request->cookie('laravel_device_new'), $request->ip(), $password_old, $password_new);
            $user->password = $password_new;
            $user->password_cambiado = 1;
            $user->password_seguro = 1;
            $user->save();
            $this->invalidarOtrasSesionesDelUsuario($usuario);
            return redirect('/');
        }


        if ($admin) {
            $user = User::find($usuario);

            if (!!$user) {
                $password_old = $user->password;
                $password_new = bcrypt($datos['password']);
                $this->saveAudit($usuario, $request->cookie('laravel_device_new'), $request->ip(), $password_old, $password_new);
                $user->password = $password_new;
                $user->save();
                $this->invalidarOtrasSesionesDelUsuario($usuario);
                return redirect('/');
            }
        }

    } 
    public function saveFirstChangeNewUser($usuario, Request $request)
    {
        if (!user()->administrador() && $usuario != user()->getId()) {
            return abort(403);
        }
        $this->validate($request, [
            'password' => 'required|confirmed|min:12',
        ]);

 
        $admin = false;
        // Revisa si $usuario es un numero
        if (is_numeric($usuario)) {
            $admin = true;
        }


        $datos = $request->all();
        $datos['password_cambiado'] = 1;


        $user = Alumno::where('Alumno', $usuario)->first();

        if (!!$user) {

            $password_old = $user->password;
            $password_new = bcrypt($datos['password']);
            $this->saveAudit($usuario, $request->cookie('laravel_device_new'), $request->ip(), $password_old, $password_new);
            $user->password = $password_new;
            $user->save();
            $this->invalidarOtrasSesionesDelUsuario($usuario);
            return redirect('/');
        }

        $user = Trabajador::where('Trabajador', $usuario)->first();

        
        if (!!$user) {
            // Si la contraseña es la misma, no se cambia
            if (Hash::check($datos['password'], $user->password)) {
                Session::flash('message', 'Error. La contraseña no puede ser la misma que la anterior.');
                return redirect()->back();
            }

            $password_old = $user->password;
            $password_new = bcrypt($datos['password']);
            $this->saveAudit($usuario, $request->cookie('laravel_device_new'), $request->ip(), $password_old, $password_new);
            $user->password_cambiado = 1;
            $user->password_seguro = 1;
            $user->password = $password_new;
            $user->save();
            $this->invalidarOtrasSesionesDelUsuario($usuario);
            return redirect('/');
        }


        if ($admin) {
            $user = User::find($usuario);

            if (!!$user) {
                $password_old = $user->password;
                $password_new = bcrypt($datos['password']);
                $this->saveAudit($usuario, $request->cookie('laravel_device_new'), $request->ip(), $password_old, $password_new);
                $user->password = $password_new;
                $user->save();
                $this->invalidarOtrasSesionesDelUsuario($usuario);
                return redirect('/');
            }
        }

    }

    private function saveAudit($usuario, $device, $ip, $old, $new)
    {
        $audit = DB::connection('sqlsrv')->table('audit.cambios_password')->insert([
            'usuario_id' => $usuario,
            'device' => $device,
            'ip' => $ip,
            'old' => $old,
            'new' => $new,
        ]);
    }

    private function invalidarOtrasSesionesDelUsuario($usuario)
    {
        $currentSessionId = session()->getId();
    
        DB::table('sessions')
            ->where('user_id', $usuario)
            ->where('id', '!=', $currentSessionId)
            ->delete();
    }
    
}
