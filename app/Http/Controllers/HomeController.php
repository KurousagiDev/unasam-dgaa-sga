<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use Evaluacion\Models\OpinionSgaDocente;
use Session;
use App\User;
use App\Alumno;
use App\Docente;
use App\Lectura;
use App\Encuesta;
use App\Trabajador;
use App\Rendimiento;
use App\CargaLectiva;
use App\Http\Requests;
use Illuminate\Http\Request;
use App\Models\Tutoria\Ficha;
use Evaluacion\Models\Progreso;
use App\Models\Alumno\Matricula;
use App\Models\Alumno\Respuesta;
use Evaluacion\Models\Evaluacion;
use Evaluacion\Models\Emprendedor;
use Evaluacion\Models\FichaDocente;
use App\Http\Controllers\Controller;

use Evaluacion\Models\FeRetornoClases;
use Evaluacion\Models\OpinionSgaAlumno;
use Evaluacion\Models\TecnologiaDigital;
use Evaluacion\Models\ActualizacionDatos;
use Evaluacion\Models\ActualizacionPerfil;
use Evaluacion\Models\EntregaDatosMoviles;
use Evaluacion\Models\AutoevaluacionCampus;
use Evaluacion\Models\NecesidadCapacitacion;
use Evaluacion\Models\SeguimientoEstudiante;
use Evaluacion\Models\SeguimientoIngresante;
use Evaluacion\Models\RenovacionDatosMoviles;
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
        if (!user()) {
            return redirect('/login');
        }

        if (guard() == 'alumno') {

            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 54)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }

            $opinion = OpinionSgaAlumno::where('alumno_id', user()->getId())->first();
            if (!$opinion) {
                return redirect(route('evaluaciones.opinionsga.alumnos.create'));
            }
            
            if (user()->rendimientos(config('settings.semestre'))->count() > 0) {
                if (user()->fichas->where('semestre', config('settings.semestre'))->count() == 0){
                    return redirect(route('alumno.ficha.create', user()));
                }
            }

            return redirect(route('alumno.show', user()->getId()));
        }

        if (guard() == 'docente') {
            if (config('settings')->pedir_ficha) {
                if (Docente::where('trabajador', user()->Trabajador)->where('semestre', config('settings')->semestre)->get()->isEmpty()) {
                    return redirect(route('trabajador.docente.create', user()->Trabajador));
                }
            }

            $opinion = OpinionSgaDocente::where('trabajador_id', user()->getId())->first();
            if (!$opinion) {
                return redirect(route('evaluaciones.opinionsga.docentes.create'));
            }

            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 49)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
            /*
                                           <iframe src="https://unmsm.online/redcap/surveys/?s=AF8LTTHDRH8JYMCN" width="100%" height="747" frameborder="0" marginheight="0" marginwidth="0">Cargando…</iframe>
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
            if (user()->id == 97) {
                return redirect(route('dashboard.coordinador', user()));
            }
            if (user()->id == 91) {
                return redirect('/certificaciones/alumnos');
            }
            if (user()->esSistemaCalidad()) {
                if (!user()->password_cambiado) {
                    return redirect(route('auth.password.reset'));
                }
                return redirect(route('calidad.proceso.index'));
            }
            if (user()->esJefeOci()) {
                return redirect(route('dashboard.jefe_oci', user()));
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


    public function alumnosCrypt()
    {

        $alumnos = Alumno::where('encriptado', 0)->take(2000)->get();
        foreach ($alumnos as $alumno) {
            $alumno->password = bcrypt(trim($alumno->password));
            $alumno->encriptado = true;
            $alumno->save();
        }

    }
    public function docentesCrypt()
    {
        $docentes = Trabajador::where('encriptado', 0)->take(1000)->get();
        foreach ($docentes as $docente) {
            $docente->password = bcrypt(trim($docente->password));
            $docente->encriptado = true;
            $docente->save();
        }
    }
    public function usuariosCrypt()
    {
        $users = User::where('encriptado', 0)->take(2000)->get();
        foreach ($users as $user) {
            $user->password = bcrypt($user->password);
            $user->encriptado = true;
            $user->save();
        }
    }
}
