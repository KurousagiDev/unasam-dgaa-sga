<?php

namespace App\Http\Controllers;

use App\CargaLectiva;
use App\Encuesta;
use App\Lectura;
use App\Models\Alumno\Matricula;
use App\Models\Alumno\Respuesta;
use App\Models\Evaluacion\Emprendedor;
use App\Models\Evaluacion\Evaluacion;
use App\Models\Evaluacion\Progreso;
use App\Models\Tutoria\Alumno;
use App\Models\Tutoria\Ficha;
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
            /*  if (!Alumno::where('alumno_id', user()->getId())->get()->isEmpty()) {
                  if (Ficha::where('alumno_id', user()->getId())->get()->isEmpty()) {
                      return redirect(route('tutoria.alumno.ficha.create', user()->getId()));
                  }
              }

            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 8)->get()->isEmpty()) {
          //      return redirect(route('encuesta.index'));
            }

            $respuestas = Respuesta::where('alumno_id', user()->getId())->where('semestre', '2019-2')->count();
            if ($respuestas < 1 && user()->escuela->id == 9) {
                return redirect(route('alumno.sondeo.create', user()->getId()));
            }
            return redirect(route('alumno.show', user()->getId()));
            */
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 10)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
            if(user()->dnis()->count() === 0){
              //  return redirect(route('alumno.edit', user()->getId()));
            }
            return redirect(route('alumno.show', user()->getId()));
        }

        if (guard() == 'docente') {
            //return redirect(route('trabajador.show', user()));
            if (user()->cursoprogramado(config('settings.semestre'))->count() > 0) {
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 9)->get()->isEmpty()) {
                  //  return redirect(route('encuesta.index'));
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
            if (user()->esPlanesEstudios()) {
                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                return redirect(route('plan_estudios.plan.index', user()->departamentos->first()));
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
            if (user()->esConsultas()) {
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
            if (user()->administrador()) {
                return redirect(route('dashboard.admin', user()));
            }

        }
        return view('pages.inicio');
    }


    public function tutoria ()
    {
        if (guard() == 'docente'){
            return redirect('/tutoria/dashboard/trabajador/'.user()->getId());
        }
        return view('tutoria.home');
    }

    public function mejora_competencias()
    {
        return view('mejora_competencias');
    }
}
