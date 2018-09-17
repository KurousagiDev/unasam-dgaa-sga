<?php

namespace App\Http\Controllers;

use App\CargaLectiva;
use App\Encuesta;
use App\Models\Alumno\Matricula;
use App\Models\Evaluacion\Progreso;
use App\Rendimiento;
use Illuminate\Http\Request;

use App\Http\Requests;
use Auth;
use Session;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{

    /**
     * Create a new controller instance.
     *
     */

    public function __construct()
    {
        $this->middleware('auth:admin,alumno,docente');
    }


    /**
     * Muestra la página principal
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        if (guard() == 'alumno') {
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                $horas = Rendimiento::joinCargaLectiva()->where('Rendimiento.Alumno', user()->getId())->whereIn('CargaLectivaZet.Ambiente', ['B300', 'B301'])
                    ->where('Rendimiento.Semestre', config('settings.semestre'))->count();

                if ($horas != 0) {
                    return redirect(route('encuesta.index'));
                }
            }

            return redirect(route('alumno.show', user()));
        }

        if (guard() == 'docente') {
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                $horas = CargaLectiva::where('Trabajador', user()->getId())->whereIn('Ambiente', ['B300', 'B301'])
                    ->where('Semestre', config('settings.semestre'))->count();

                if ($horas != 0) {
                    return redirect(route('encuesta.index'));
                }
            }
            return redirect(route('trabajador.show', user()));
        }

        if (guard() == 'admin') {
            if (user()->esDirectorDepartamento()) {
                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                return redirect(route('departamento.show', user()->departamentos->first()));
            }
            if (user()->esJefeLaboratorio()) {
                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                return redirect(route('user.show', user()));
            }
            if (user()->esSecretarioFacultad()) {
                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                return redirect(route('user.show', user()));
            }

            if (user()->esDirectorEscuela()) {
                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                // return redirect(route('escuela.matricula.sinpago.index', user()->escuelas->first()));
                return redirect(route('escuela.show', user()->escuelas->first()));
            }

            if (!user()->administrador()) {
                return redirect(route('user.show', user()));
            }

        }
        return view('pages.inicio');
    }
}
