<?php

namespace App\Http\Controllers;

use App\CargaLectiva;
use App\Docente;
use App\Encuesta;
use App\Lectura;
use App\Models\Alumno\Matricula;
use App\Models\Alumno\Respuesta;
use Evaluacion\Models\ActualizacionDatos;
use Evaluacion\Models\AutoevaluacionCampus;
use Evaluacion\Models\Emprendedor;
use Evaluacion\Models\EntregaDatosMoviles;
use Evaluacion\Models\Evaluacion;
use Evaluacion\Models\FichaDocente;
use Evaluacion\Models\NecesidadCapacitacion;
use Evaluacion\Models\Progreso;
use Evaluacion\Models\RenovacionDatosMoviles;
use Evaluacion\Models\TecnologiaDigital;
use App\Models\Tutoria\Alumno;
use App\Models\Tutoria\Ficha;
use App\Rendimiento;
use Illuminate\Http\Request;

use App\Http\Requests;
use Auth;
use DB;
use Session;
use App\Http\Controllers\Controller;
use Evaluacion\Models\ActualizacionPerfil;
use Evaluacion\Models\FeRetornoClases;
use Evaluacion\Models\SeguimientoEstudiante;
use Evaluacion\Models\SeguimientoIngresante;
use Evaluacion\Models\ServicioEducativoAlumno;
use Evaluacion\Models\ServicioEducativoDocente;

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
            
            if (ActualizacionPerfil::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.actualizacion_perfil.create'));
            }

            if (user()->encuestable) {
            
                if (user()->dnis()->count() === 0) {
                    return redirect(route('alumno.edit', user()->getId()));
                }
            }
            if (user()->Activo && !in_array(user()->proceso_ingreso, ['2021-2', '2022-1'])) {
                if (SeguimientoEstudiante::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->get()->isEmpty()) {
                    return redirect('/evaluaciones/seguimiento/estudiantes');
                }
                /*   if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 30)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }*/
            }
            if (user()->Activo && in_array(user()->proceso_ingreso, ['2021-2', '2022-1'])) {
                if (SeguimientoIngresante::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->get()->isEmpty()) {
                    return redirect('/evaluaciones/seguimiento/ingresantes');
                }
            }

            /*
            if (FeRetornoClases::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->get()->isEmpty()) {
                return redirect('/evaluaciones/fe_retorno_clases/create');
            }
*/
            return redirect(route('alumno.show', user()->getId()));
        }

        if (guard() == 'docente') {
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 30)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }/*
            if (ServicioEducativoDocente::where('trabajador_id', user()->getId())->get()->isEmpty()) {
                return redirect('/evaluaciones/servicio_educativo/docentes');
            }*/
            if (config('settings')->pedir_ficha) {
                if (Docente::where('trabajador', user()->Trabajador)->where('semestre', config('settings')->semestre)->get()->isEmpty()) {
                    return redirect(route('trabajador.docente.create', user()->Trabajador));
                }
            }
            /*
            if (AutoevaluacionCampus::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.autoevaluacion_campus.create'));
            }
            if (Progreso::where('evaluacion_id', 3)->where('usuario_type', get_class(user()))
                ->where('usuario_id', user()->getId())->get()->count() < 1) {
                return redirect(route('evaluaciones.progreso.create', ['evaluacion' => 3]));
            }
            */
            //return redirect(route('trabajador.show', user()));
            /* if (user()->cursoprogramado(config('settings.semestre'))->count() > 0) {
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 9)->get()->isEmpty()) {
                  //  return redirect(route('encuesta.index'));
                }
            }
           */
            return redirect(route('trabajador.show', user()));
        }

        if (guard() == 'admin') {
            if (user()->esSistemaCalidad()) {
                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                return redirect(route('calidad.proceso.index'));
            }
            if (user()->esTesoreria()) {
                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                return redirect('/tesoreria/vouchers');
            }
            if (user()->esDirectorDepartamento()) {
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 24)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }

                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                /*    $cursos = DB::connection('sqlsrv')->table('audit.cursos_eliminados_presenciales')
                    ->whereIn('departamento_id', user()->departamentos()->pluck('id')->toArray())->get();
                $cursos = $this->convierteConsultaAObjeto($cursos);
                return view('app.departamento.cursos_presenciales_eliminados', compact('cursos'));*/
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
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 24)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }

                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                // return redirect(route('escuela.matricula.sinpago.index', user()->escuelas->first()));
                return redirect(route('escuela.show', user()->escuelas->first()));
            }
            if (user()->id === 97) {
                return redirect(route('dashboard.coordinador', user()));
            }
            if (user()->id === 91) {
                return redirect('/certificaciones/alumnos');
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


    public function tutoria()
    {
        if (guard() == 'docente') {
            return redirect('/tutoria/dashboard/trabajador/' . user()->getId());
        }
        return view('tutoria.home');
    }

    public function mejora_competencias()
    {
        return view('mejora_competencias');
    }
}
