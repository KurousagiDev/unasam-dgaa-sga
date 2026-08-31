<?php

namespace App\Http\Controllers;

use App\Foto;
use App\Http\Requests\MatriculaRequest as Request;
use App\Models\Alumno\OrdenMerito;
use App\Models\Asistencia\Clase;
use App\Models\Asistencia\Clases;
use App\Models\Sga\Constancia;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Faker\Provider\Uuid;
use Fenos\Notifynder\Facades\Notifynder;

use App\Http\Requests;
use App\Alumno;
use DB;
use PDF;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use App\Models\Audit\Alumno\CambioDni;
use App\Models\Maestros\Semestre;
use App\Models\Sga\Cronograma;
use stdClass;

class AlumnoController extends Controller
{
    use AsignaVariables;

    /**
     * Create a new controller instance.
     *
     */
    public function __construct()
    {
        if (guard() == 'admin') {
            $this->middleware('auth:admin');
        } else {
            $this->middleware('auth:admin', ['only' => ['index', 'create', 'store', 'destroy']]);
            $this->middleware('auth:alumno', ['only' => ['edit', 'update', 'rci', 'uploadPhoto', 'reportesIndex', 'cursosFaltantes', 'vecesLlevadas']]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $this->validate($request, [
            'q' => 'min:4'
        ]);

        $criterio = $request->has('q') ? $request->get('q') : '';
        $activos = $request->has('a') ? true : false;


        if ($request->has('q')) {
            DB::enableQueryLog();
            $resultados = Alumno::select('alumno', 'NombreCompleto', 'Activo', 'Escuela', 'Dni', 'Varon')
                ->where('alumno', 'LIKE', '%' . $criterio . '%')
                ->orWhere('NombreCompleto', 'LIKE', '%' . decode($criterio) . '%')
                ->orWhere('Dni', 'LIKE', '%' . decode($criterio) . '%')
                ->get()
                ->whereInLoose('Escuela', user()->escuelas()->pluck('id')->toArray());
            $time = array_get(DB::getQueryLog(), '0.time');
            DB::disableQueryLog();
            $time = number_format(($time / 1000), 2);

            if ($activos) {
                $resultados = $resultados->whereLoose('Activo', 1);
            }

            $resultados->map(function ($resultado) {
                return $resultado->nombre = $resultado->NombreCompleto;
            });
        }
        return view('app.alumno.index', compact('criterio', 'resultados', 'time'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    }

    /**
     * * Display the specified resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function show(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }


        $semestre = $this->inicializarSemestre();

        $start = microtime(true);

        $params = [
            $alumno->alumno,
            $alumno->Escuela,
            $alumno->Curricula,
            config('settings')->semestre,
        ];
        
        $result = DB::connection('sqlsrv')->select(
            "EXEC kw_alumnos_resumen_curricular ?,?,?,?",
            $params
        );
        /*
        \Log::info('kw_alumnos_resumen_curricular', [
            'params' => $params,
            'ms' => round((microtime(true) - $start) * 1000, 2),
            'count' => count($result),
        ]);
        */
        $promedios = collect($result)->first();
        
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));

        $vouchers = $alumno->vouchers()->where('semestre', $semestre)->get();

        $validacion = $alumno->matriculas()->where('semestre', $semestre)->first();

        $fecha_final_validacion = Cronograma::where('proceso_id', 18)->where('semestre', $semestre)->first();
        $fecha_final_validacion = $fecha_final_validacion ? $fecha_final_validacion->fecha_fin : null;

        return view('app.alumno.show', compact('alumno', 'promedios', 'cursos', 'vouchers', 'semestre', 'validacion', 'fecha_final_validacion'));
    }

    /**
     * Resumen académico del alumno (condición, créditos y último semestre).
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function resumenAcademico(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        $semestre = $this->inicializarSemestre();
        $resumen_academico = $alumno->getCondicionAcademica($semestre);
        $ciclos_consecutivos = $this->convierteConsultaAObjeto(
            DB::connection('sqlsrv')->select('sga.kw_alumno_matricula_ciclos_ofertados ?, ?', [$alumno->codigo, $semestre])
        );
        $ciclo_maximo = $ciclos_consecutivos->where('es_ciclo_maximo', true)->first();

        return view('app.alumno.resumen_academico', compact('alumno', 'semestre', 'resumen_academico', 'ciclo_maximo'));
    }

    /**
     * Recomendación / prioridad de cursos disponibles (vista de apoyo a matrícula).
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function recomendacionCursos(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        $semestre = $this->inicializarSemestre();

        return view('app.alumno.recomendacion_cursos', compact('alumno', 'semestre'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function actualizarDatos(Alumno $alumno)
    {
        $this->authorizeForUser(user(), 'actualizar_datos', $alumno);

        if ($alumno->actualizado) {
            return redirect(route('alumno.show', $alumno))->withStatus('Sus datos ya fueron actualizados antes.')->withAlert('danger');
        }

        return view('app.alumno.actualizar_datos')->withAlumno($alumno);
    }
    public function guardarDatosActualizados(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'actualizar_datos', $alumno);

        $this->validate($request, [
            'Dni' => 'required|size:8',
            'Celular' => 'required',
            'Email' => 'required|email',
            'correo_institucional' => 'email',
            'leido_y_actualizado' => 'accepted'
        ]);

        CambioDni::create([
            'alumno_id' => $alumno->id,
            'dni_original' => $alumno->Dni,
            'dni_nuevo' => $request->get('Dni'),
            'user_id' => user()->getId(),
            'user_type' => get_class(user()),
            'fecha_modificacion' => Carbon::now()->toDateTimeString()
        ]);

        $alumno->Dni = $request->get('Dni');
        $alumno->Celular = $request->get('Celular');
        $alumno->Email = $request->get('Email');
        $alumno->correo_institucional = $request->get('correo_institucional');
        $alumno->actualizado = true;
        $alumno->save();

        return redirect(route('alumno.show', $alumno))->withStatus('Se ha guardado su actualización de datos de contacto correctamente. Gracias.')->withAlert('success');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */

    public function edit(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        if (user()->esConsultas()) {
            abort(403);
        }
        return view('app.alumno.edit')->withAlumno($alumno);
    }

    public function update(Request $request, Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        if (user()->esConsultas()) {
            abort(403);
        }

        if (!$request->has('pago') && !$request->has('Activo')) {
            $this->validate($request, [
                'Dni' => 'digits:8',
                'Ubigeo' => 'required|digits:6',
                'Direccion' => 'required',
                'FechaNacimiento' => 'required',
                'Email' => 'required|email',
                'Celular' => 'required'
            ]);
        }
        if (user()->administrador()) {
            $this->validate($request, [
                'ApellidoPaterno' => 'required',
                'ApellidoMaterno' => 'required',
                'Nombre' => 'required',
                'Dni' => 'required|digits:8',
            ]);

            $alumno->ApellidoPaterno = decode($request->get('ApellidoPaterno'));
            $alumno->ApellidoMaterno = decode($request->get('ApellidoMaterno'));
            $alumno->Nombre = decode($request->get('Nombre'));
            $alumno->Dni = $request->get('Dni');
        }

        $alumno->Direccion = decode($request->get('Direccion'));
        $alumno->Celular = $request->get('Celular');
        $alumno->Telefono = $request->get('Telefono');
        $alumno->Email = $request->get('Email');
        $alumno->correo_institucional = $request->get('correo_institucional');
        $alumno->Varon = $request->get('Varon');
        $alumno->FechaNacimiento = $request->get('FechaNacimiento');
        $alumno->PaginaWeb = $request->get('PaginaWeb');
        $alumno->Ubigeo = $request->get('Ubigeo');
        $alumno->NombreCompleto = trim($alumno->ApellidoPaterno . ' ' . $alumno->ApellidoMaterno . ' ' . $alumno->Nombre);

        $alumno->save();

        if (user()->administrador()) {
            CambioDni::create([
                'alumno_id' => $alumno->id,
                'dni_original' => $alumno->Dni,
                'dni_nuevo' => $request->get('Dni'),
                'user_id' => user()->getId(),
                'user_type' => get_class(user()),
                'fecha_modificacion' => Carbon::now()->toDateTimeString()
            ]);
        }


        if ($request->ajax()) {
            return response(['Cambios guardados'], 200);
        }

        return back()->withStatus('Cambios guardados satisfactoriamente')->withAlert('success');
    }
    public function activar(Request $request, Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        if (user()->esConsultas()) {
            abort(403);
        }


        $alumno->Activo = $request->get('Activo');

        $alumno->save();

        if ($request->ajax()) {
            return response(['Cambios guardados'], 200);
        }

        return back()->withStatus('Cambios guardados satisfactoriamente')->withAlert('success');
    }

    public function updatePassword(Alumno $alumno, Request $request)
    {

        $this->validate($request, [
            'password' => 'confirmed|required',
            'currentPassword' => 'required'
        ]);


        if (trim($alumno->password) != $request->get('currentPassword')) {
            return back()->withStatus('La contraseña ingresada no concuerda con su contraseña actual')->withAlert('danger');
        }

        $alumno->update([
            'password' => $request->get('password')
        ]);

        return back()->withStatus('Contraseña cambiada satisfactoriamente')->withAlert('success');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function showNoti($noti)
    {
        $notificacion = Notifynder::findNotificationById($noti);
        Notifynder::readOne($noti);
        return view('pages.alumno.notificacion')->withNotificacion($notificacion);
    }




    public function reporteInasistencias(Request $request, Alumno $alumno)
    {

        $semestre = $request->get('semestre');
        $cursos = $alumno->rendimientosSinCurricula($semestre)->get();
        
        if ($request->has('pdf')) {
            $cursos = DB::connection('sqlsrv')->select('EXEC asistencia.usako_asistencia_alumno ?,?', [$semestre, $alumno->getId()]);
            $cursos = $this->convierteConsultaAObjeto($cursos);
            return PDF::loadView('app.alumno.inasistencias.print', compact('cursos', 'alumno', 'semestre'))
                ->stream('Reporte de inasistencias - ' . $alumno->getId() . ' - ' . $semestre . '.pdf');
        }
        $num_semana = Clases::select('clases.numero_semana')->join('asistencia.sesiones', 'clases.sesion_id', '=', 'sesiones.id')
            ->where('Semestre', $semestre)->groupBy('clases.numero_semana')->orderBy('clases.numero_semana')->get();

        foreach ($cursos as $rendimiento) {
            $rendimiento->sesiones = collect(DB::connection('sqlsrv')->select("exec asistencia.usako_num_sesiones ?", [$rendimiento->Rendimiento]));
            $rendimiento->inasistencias = collect(DB::connection('sqlsrv')->select("exec asistencia.kw_inasistencia_por_estudiante_por_clase ?", [$rendimiento->Rendimiento]));

            $rendimiento->clasesdictadas = $rendimiento->inasistencias->whereLoose('Rendimiento', $rendimiento->Rendimiento)->whereInLoose('estado', ['P', 'A'])->count();
            $rendimiento->total_clases = count($rendimiento->sesiones);

            $rendimiento->efectivas_presentes = $rendimiento->inasistencias->whereLoose('Rendimiento', $rendimiento->Rendimiento)->whereLoose('estado', 'P')->count();
            $rendimiento->efectivas_presentes_porcentaje = round(($rendimiento->efectivas_presentes / ($rendimiento->clasesdictadas == 0 ? 1 : $rendimiento->clasesdictadas)) * 100, 2);
            $rendimiento->efectivas_ausentes = $rendimiento->inasistencias->whereLoose('Rendimiento', $rendimiento->Rendimiento)->whereLoose('estado', 'A')->count();
            $rendimiento->efectivas_ausentes_porcentaje = round(($rendimiento->efectivas_ausentes / ($rendimiento->clasesdictadas == 0 ? 1 : $rendimiento->clasesdictadas)) * 100, 2);

            $rendimiento->lectivas_presentes = $rendimiento->inasistencias->whereLoose('Rendimiento', $rendimiento->Rendimiento)->whereLoose('estado', 'P')->count();
            $rendimiento->lectivas_presentes_porcentaje = round(($rendimiento->lectivas_presentes / ($rendimiento->total_clases == 0 ? 1 : $rendimiento->total_clases)) * 100, 2);
            $rendimiento->lectivas_ausentes = $rendimiento->inasistencias->whereLoose('Rendimiento', $rendimiento->Rendimiento)->whereLoose('estado', 'A')->count();
            $rendimiento->lectivas_ausentes_porcentaje = round(($rendimiento->lectivas_ausentes / ($rendimiento->total_clases == 0 ? 1 : $rendimiento->total_clases)) * 100, 2);
        }

        return view('pages.alumno.Inasistencias.index', compact('alumno', 'cursos', 'num_semana', 'inasistencias'));
    }

    public function constancia(Alumno $alumno, Request $request)
    {
        $re_emitir = false;
        $uuid = Uuid::uuid();
        if (user()->administrador()) {
            $re_emitir = $request->has('corregir');
            $uuid = $request->get('uuid');
        }

        $tipo = 'pronabec2022b';

        $constancia_generada = Constancia::where('tipo', $tipo)->where('receptor_id', $alumno->getId())->where('receptor_type', get_class($alumno))->first();

        if ($constancia_generada && !$re_emitir) {
            return redirect('/constancias/verificar/' . $constancia_generada->uuid);
        }
        $resultados = DB::connection('sqlsrv')->select('EXEC sga.kw_pronabec_consulta_habilitado ?,?', ['2021-1', $alumno->getId()]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        $resultado = $resultados->first();

        $tipo = 'pronabec2022b';
        $numero = Constancia::where('tipo', $tipo)->get()->count();

        $constancia = Constancia::create([
            'uuid' => $uuid,
            'codigo' => 'C' . config('settings.semestre') . '-' . $tipo . '-' . Carbon::now()->timestamp . '-' . $numero . '-' . rand(1, 10),
            'numero' => $numero + 1,
            'tipo' => $tipo,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user()->getId(),
            'emisor_type' => get_class(user())
        ]);
        $pdf = PDF::loadView('certificaciones.alumno.pronabec', compact('resultado', 'alumno', 'constancia'))
            ->save(storage_path('app/public/constancias/' . $tipo . '/' . $constancia->codigo . '.pdf'));
        // return view('pages.alumno.constancia', compact('resultados', 'nombre', 'dni', 'codigo', 'Escuela', 'titulo', 'alumno'));

        return redirect('/constancias/verificar/' . $constancia->uuid);
    }

    public function constanciaEspecial(Alumno $alumno, Request $request)
    {
        if (!user()->administrador()) {
            if ($alumno->codigo != '191.2503.059' && $alumno->codigo != '191.3503.023') {
                abort(403, 'La emisión de constancias se encuentra suspendida temporalemente,');
            }
        }

        $re_emitir = false;
        $uuid = Uuid::uuid();
        $tipo = 'pronabec2021E';

        if (user()->administrador()) {
            $re_emitir = $request->has('corregir');
            $uuid = $request->get('uuid');
            $tipo = 'pronabec2021';
        }


        $constancia_generada = Constancia::where('tipo', $tipo)->where('receptor_id', $alumno->getId())->where('receptor_type', get_class($alumno))->first();

        if ($constancia_generada && !$re_emitir) {
            return redirect('/constancias/verificar/' . $constancia_generada->uuid);
        }

        $resultados = DB::connection('sqlsrv')->select('EXEC sga.kw_pronabec_consulta_habilitado ?,?', ['2020-1', $alumno->getId()]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        $resultado = $resultados->first();

        $numero = Constancia::where('tipo', $tipo)->get()->count();

        $constancia = Constancia::create([
            'uuid' => $uuid,
            'codigo' => 'C' . config('settings.semestre') . '-' . $tipo . '-' . Carbon::now()->timestamp . '-' . $numero . '-' . rand(1, 10),
            'numero' => $numero + 1,
            'tipo' => $tipo,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user()->getId(),
            'emisor_type' => get_class(user())
        ]);
        $pdf = PDF::loadView('certificaciones.alumno.pronabec_especial', compact('resultado', 'alumno', 'constancia'))
            ->save(storage_path('app/public/constancias/' . $tipo . '/' . $constancia->codigo . '.pdf'));
        // return view('pages.alumno.constancia', compact('resultados', 'nombre', 'dni', 'codigo', 'Escuela', 'titulo', 'alumno'));

        return redirect('/constancias/verificar/' . $constancia->uuid);
    }


    public function constanciaVerifica($constancia)
    {

        $constancia = Constancia::where('uuid', $constancia)->firstOrFail();

        $archivo = storage_path('app/public/constancias/' . $constancia->tipo . '/' . $constancia->codigo . '.pdf');
        return response()->file($archivo);
    }

    public function constanciaVerificaPronabecAntiguo($orden)
    {

        $orden = DB::connection('sqlsrv')->table('sga.orden_merito_ex')->find($orden);
        $alumno = Alumno::findOrFail($orden->Alumno);
        $tipo = 'pronabec_antiguo';

        $constancia_generada = Constancia::where('tipo', $tipo)->where('receptor_id', $alumno->getId())->where('receptor_type', get_class($alumno))->first();

        if ($constancia_generada) {
            return redirect('/constancias/verificar/' . $constancia_generada->uuid);
        }

        $resultados = DB::connection('sqlsrv')->select('EXEC sga.kw_pronabec_consulta_habilitado_antiguo ?', [$orden->id]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        $resultado = $resultados->first();

        $numero = Constancia::where('tipo', $tipo)->get()->count();

        $constancia = Constancia::create([
            'uuid' => Uuid::uuid(),
            'codigo' => 'C2020-' . $tipo . '-' . Carbon::now()->timestamp,
            'numero' => $numero + 1,
            'tipo' => $tipo,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user() ? user()->getId() : $alumno->getId(),
            'emisor_type' => get_class(user() ? user() : $alumno)
        ]);

        $pdf = PDF::loadView('certificaciones.alumno.pronabec_antiguo', compact('resultado', 'alumno', 'constancia'))
            ->save(storage_path('app/public/constancias/' . $tipo . '/' . $constancia->codigo . '.pdf'));
        // return view('pages.alumno.constancia', compact('resultados', 'nombre', 'dni', 'codigo', 'Escuela', 'titulo', 'alumno'));
        return redirect('/constancias/verificar/' . $constancia->uuid);
    }

}
