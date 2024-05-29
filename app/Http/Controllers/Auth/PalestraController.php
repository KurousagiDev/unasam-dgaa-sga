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

class PalestraController extends Controller
{
    /**
     * Inicializar
     */
    public function __construct()
    {
        //   $this->middleware('guest:' . guard(), ['except' => 'logout']);
    }

    /**
     * Muestra la página de ingreso.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showLoginForm(Request $request)
    {
        return view('auth.palestra.login');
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
        $url = "https://palestra.tirantonline.com/ticket/get?user=UNASAM&password=PALESTRA";
       // $url = "https://palestra.tirantonline.com/ticket/get?user={$request->get('usuario')}&password={$request->get('password')}";
        /* Realizamos la peticion del ticket al servidor PALESTRA */

        try {
            if ($respuesta = fopen($url, "r")) {
                /* Obtenemos la respuesta del servidor PALESTRA */
                $ticket = (fgets($respuesta));
                if ($ticket == -1) {
                    return back()->with('error', 'Error al intentar conectarse con el servidor de Palestra');
                } else {
                    /* Redireccionamos al usuario a la URL con acceso */
                    //dd($ticket);
                    return redirect($ticket);
                   // header("Location: $ticket");
                }
            } else {
                return back()->with('error', 'Error al intentar conectarse con el servidor de Palestra');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error al intentar conectarse con el servidor de Palestra');
        }

        return back();
    }

}
