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
use ZipArchive;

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
            return redirect('/home');
        }

        if (guard() == 'alumno') {
        /*    if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 61)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }  
            

            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 55)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 56)->get()->isEmpty()) {
                return redirect(route('encuesta2.index'));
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
*/
            return redirect(route('alumno.show', user()->getId()));
        }

        if (guard() == 'docente') {
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 55)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
           /*  if (config('settings')->pedir_ficha) {
                if (Docente::where('trabajador', user()->Trabajador)->where('semestre', config('settings')->semestre)->get()->isEmpty()) {
                    return redirect(route('trabajador.docente.create', user()->Trabajador));
                }
            }
           if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 51)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }*/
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

    /**
     * Información de PHP (solo administradores del sistema).
     */
    public function phpInfo()
    {
        if (!user() || !user()->administrador()) {
            abort(403);
        }

        ob_start();
        phpinfo();

        return response(ob_get_clean())->header('Content-Type', 'text/html; charset=UTF-8');
    }

    /**
     * Divide un CSV en partes de 2 500 líneas (cabecera + 2 499 filas de datos) y devuelve un ZIP.
     */
    public function procesaCSV(Request $request)
    {   
        if ($request->isMethod('get')) {
            return view('test.procesa_csv');
        }

        $source = $request->get('source', 'storage');
        $path = null;
        $baseName = 'alumnos';

        if ($source === 'upload') {
            $this->validate($request, [
                'csv' => 'required|file|max:512000',
            ]);

            $uploaded = $request->file('csv');
            if (!$uploaded) {
                return back()->withErrors(['csv' => 'No se recibió el archivo CSV.']);
            }
            $path = $uploaded->getRealPath();
            $baseName = pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME);
        } else {
            $path = storage_path('app/alumnos.csv');
            if (!file_exists($path)) {
                return back()->withErrors(['csv' => 'No se encontró el archivo storage/app/alumnos.csv']);
            }
        }

        $fh = fopen($path, 'rb');
        if ($fh === false) {
            return back()->withErrors(['csv' => 'No se pudo leer el archivo.']);
        }

        $header = fgets($fh);
        if ($header === false || $header === '') {
            fclose($fh);

            return back()->withErrors(['csv' => 'El archivo está vacío.']);
        }

        $linesPerFile = 2500;
        $dataLinesPerChunk = $linesPerFile - 1;

        $zip = new ZipArchive();
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $baseName);
        if ($safeBase === '') {
            $safeBase = 'archivo';
        }

        $tempDir = storage_path('app/temp');
        if (!is_dir($tempDir)) {
            @mkdir($tempDir, 0755, true);
        }
        $zipPath = $tempDir . DIRECTORY_SEPARATOR . $safeBase . '_partes_' . time() . '.zip';

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            fclose($fh);

            return back()->withErrors(['csv' => 'No se pudo crear el archivo ZIP.']);
        }

        $part = 1;
        $dataLinesInChunk = 0;
        $currentChunk = $header;

        while (($line = fgets($fh)) !== false) {
            $currentChunk .= $line;
            $dataLinesInChunk++;

            if ($dataLinesInChunk >= $dataLinesPerChunk) {
                $zip->addFromString(
                    $safeBase . '_parte_' . str_pad((string) $part, 4, '0', STR_PAD_LEFT) . '.csv',
                    $currentChunk
                );
                $part++;
                $dataLinesInChunk = 0;
                $currentChunk = $header;
            }
        }
        fclose($fh);

        if ($dataLinesInChunk > 0) {
            $zip->addFromString(
                $safeBase . '_parte_' . str_pad((string) $part, 4, '0', STR_PAD_LEFT) . '.csv',
                $currentChunk
            );
        } elseif ($part === 1) {
            $zip->addFromString(
                $safeBase . '_parte_0001.csv',
                $header
            );
        }

        $zip->close();

        if (!file_exists($zipPath) || filesize($zipPath) === 0) {
            return back()->withErrors(['csv' => 'El ZIP generado está vacío o no se pudo crear correctamente.']);
        }

        // Evita contaminación de salida que pueda corromper la descarga en algunos entornos.
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        register_shutdown_function(function () use ($zipPath) {
            @unlink($zipPath);
        });

        return response()->download($zipPath, $safeBase . '_partes.zip', [
            'Content-Type' => 'application/zip',
            'Content-Transfer-Encoding' => 'binary',
        ]);
    }
}
