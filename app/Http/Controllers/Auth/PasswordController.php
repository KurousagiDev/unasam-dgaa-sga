<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
        $this->middleware('auth:admin');
    }

    public function saveFirstChange(Request $request)
    {
        $this->validate($request, [
            'password' => 'required|confirmed'
        ]);

        $datos = $request->all();
        $datos['password_cambiado'] = 1;
        user()->update($datos);

        return redirect('/');
    }

    public function firstChange()
    {
        if (!user()->password_cambiado) {
            return view('auth.passwords.reset');
        }

        return redirect('/');
    }
}
