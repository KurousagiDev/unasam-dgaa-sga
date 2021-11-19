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
                ->orWhere('NombreCompleto', 'LIKE', '%' . utf8_decode($criterio) . '%')
                ->orWhere('Dni', 'LIKE', '%' . utf8_decode($criterio) . '%')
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
        $promedios = collect(DB::connection('sqlsrv')->select(
            "exec kw_alumnos_resumen_curricular ?,?,?,?",
            [$alumno->alumno, $alumno->Escuela, $alumno->Curricula, config('settings')->semestre]
        ))->first();

        $cursos = $alumno->rendimientosSinCurricula(config('settings')->semestre)->get();

        $cursos->map(function ($curso) use ($alumno) {
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', '2018-0')
                ->where('Semestre', '!=', '2019-0')
                ->where('Semestre', '!=', '2020-0')
                ->count();
        });
        $resultados = DB::connection('sqlsrv')->select('EXEC sga.kw_pronabec_consulta_habilitado ?,?', ['2020-1', $alumno->getId()]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        $resultado = $resultados->first();
        $beca = !!$resultado;
        $titulo = '';

        $estado_alumno = [
            'estado' => $promedios->creditosaprobados >= 12 ? ($promedios->promediosemestreanterior >= 13 ? 'Regular destacado' : 'Regular') : 'Irregular',
            'creditos' => $promedios->creditosaprobados >= 12 ? ($promedios->promediosemestreanterior >= 13 ? 25 : 24) : 11
        ];


        return view('app.alumno.show', compact('alumno', 'promedios', 'cursos', 'estado_alumno', 'titulo', 'beca'));
    }

    /**
     * Show the form for editing the specified resource.
     *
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

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        if (user()->esConsultas()) {
            abort(403);
        }

        $datos = $request->all();
        if (!$request->has('pago') && !$request->has('Activo')) {
            $this->validate($request, [
                'Dni' => 'required|digits:8',
                //  'Ubigeo' => 'required|digits:6',
                'Direccion' => 'required',
                'FechaNacimiento' => 'required',
                'Email' => 'required|email',
                'Telefono' => 'required|digits:9'
            ]);
            $datos['Direccion'] = utf8_decode($datos['Direccion']);
        }
        if ($request->has('password')) {
            $datos['password'] = utf8_decode($datos['password']);
        }


        $alumno->update($datos);

        if ($request->ajax()) {
            return response(['Cambios guardados'], 200);
        }

        return redirect(route('alumno.show', $alumno));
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

    public function uploadPhoto(Alumno $alumno)
    {
        //return;
        return view('pages.alumno.photo')->withAlumno($alumno);
    }

    public function savePhoto(Alumno $alumno, Request $request)
    {
        if (user()->esConsultas()) {
            abort(403);
        }
        // return;
        Storage::disk('fotos')->put($alumno->alumno . '.jpg', File::get($request->file('foto')));
        Session::put('message', 'Foto subida');
        Foto::updateOrCreate(['alumno_id' => $alumno->alumno, 'semestre' => config('settings')->semestre], [
            'alumno_id' => $alumno->alumno,
            'semestre' => config('settings')->semestre,
            'mensaje' => '',
            'foto_correcta' => false,
            'revisado' => false,
            'notificar' => true
        ]);
        return back();
    }

    public function showNoti($noti)
    {
        $notificacion = Notifynder::findNotificationById($noti);
        Notifynder::readOne($noti);
        return view('pages.alumno.notificacion')->withNotificacion($notificacion);
    }

    public function rci(Alumno $alumno, Request $request)
    {
        if (user()->esConsultas()) {
            //    abort(403);
        }
        $cursos = DB::connection('sqlsrv')->select('spIT_CAReporteCurricularIntegral ?,?,?', [$alumno->getId(), $alumno->Escuela, $alumno->Curricula]);
        //$semestre = Semestre::findOrFail(config('settings')->semestre);
        $cursos = $this->convierteConsultaAObjeto($cursos);
        return PDF::loadView('pages.alumno.rci.show', compact('cursos', 'alumno'))->setOption('footer-center', 'P-[page]')->stream('RCI - ' . $alumno->getId() . '.pdf');
    }

    public function rci2(Alumno $alumno, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_rci ?', [$alumno->getId()]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $datos = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_alumno_promedio_semestre_anterior ?,?,?,?", [
            $alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre
        ]))->first();

        /** Agrupa por ciclo */
        $ciclos_group = $cursos->groupBy('ciclo.valor');
        $ciclos = collect([]);
        foreach ($ciclos_group as $ciclo_group) {
            $ciclos->push((object)['datos' => $ciclo_group->first()->ciclo, 'cursos' => $ciclo_group]);
        }

        return PDF::loadView('app.alumno.rci.show', compact('ciclos', 'alumno', 'datos'))->setOption('footer-center', 'P-[page]')->stream('RCI - ' . $alumno->getId() . '.pdf');
    }

    public function cursosFaltantes(Alumno $alumno, Request $request)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select('spIT_CACursosFaltantesZet ?,?,?,?,?,?,?', [$alumno->getId(), $alumno->Escuela, $alumno->Curricula, $semestre, 'B', 'A', 'O']);
        //$semestre = Semestre::findOrFail(config('settings')->semestre);

        return PDF::loadView('pages.alumno.cursos_faltantes.show', compact('cursos', 'alumno', 'semestre'))->setOption('footer-center', 'P-[page]')->stream('Cursos Faltantes - ' . $alumno->getId() . '.pdf');
    }

    public function vecesLlevadas(Alumno $alumno, Request $request)
    {
        if (user()->esConsultas()) {
            abort(403);
        }
        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select('kw_analisis_academico_curricula_nueva ?', [$alumno->getId()]);
        //$semestre = Semestre::findOrFail(config('settings')->semestre);

        return PDF::loadView('pages.alumno.veces_llevadas.show', compact('cursos', 'alumno', 'semestre'))->setOption('footer-center', 'P-[page]')->stream('Veces llevadas - ' . $alumno->getId() . '.pdf');
    }

    public function reportesIndex(Request $request, Alumno $alumno)
    {
        return view('pages.alumno.reportes_index', compact('alumno'));
    }

    public function reporteInasistencias(Request $request, Alumno $alumno)
    {

        $semestre = $request->get('semestre');
        $cursos = $alumno->rendimientosSinCurricula($semestre)->get();

        $num_semana = Clases::select('clases.numero_semana')->join('asistencia.sesiones', 'clases.sesion_id', '=', 'sesiones.id')
            ->where('Semestre', $semestre)->groupBy('clases.numero_semana')->orderBy('clases.numero_semana')->get();

        $inasistencias = collect(DB::connection('sqlsrv')->select('exec asistencia.ck_inasistencia_por_estudiante_por_clase ?,?', [$alumno->getId(), $semestre]));

        $cursos->map(function ($curso) use ($inasistencias, $num_semana) {
            $curso->sesiones = DB::connection('sqlsrv')->select('exec asistencia.ck_num_sesiones ?', [$curso->Rendimiento]);
            $curso->clasesdictadas = $inasistencias->whereLoose('Rendimiento', $curso->Rendimiento)->whereInLoose('estado', ['P', 'A'])->count();
            $curso->totalclases = ($num_semana->count()) * (count($curso->sesiones));
            return $curso;
        });


        return view('pages.alumno.Inasistencias.index', compact('alumno', 'cursos', 'num_semana', 'inasistencias'));
    }

    public function constancia(Alumno $alumno)
    {
        /*if (!user()->administrador()) {
          //  abort(403, 'La emisión de constancias se encuentra suspendida temporalemente,');
        }*/

        $tipo = 'pronabec2021';

        $constancia_generada = Constancia::where('tipo', $tipo)->where('receptor_id', $alumno->getId())->where('receptor_type', get_class($alumno))->first();

        if ($constancia_generada) {
            return redirect('/constancias/verificar/' . $constancia_generada->uuid);
        }

        $resultados = DB::connection('sqlsrv')->select('EXEC sga.kw_pronabec_consulta_habilitado ?,?', ['2020-1', $alumno->getId()]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        $resultado = $resultados->first();

        $tipo = 'pronabec2021';
        $numero = Constancia::where('tipo', $tipo)->get()->count();

        $constancia = Constancia::create([
            'uuid' => Uuid::uuid(),
            'codigo' => 'C' . config('settings.semestre') . '-' . $tipo . '-' . Carbon::now()->timestamp,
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

    public function constanciaEspecial(Alumno $alumno)
    {
        if ($alumno->codigo != '191.2503.059' && $alumno->codigo != '191.3503.023') {
            abort(403, 'La emisión de constancias se encuentra suspendida temporalemente,');
        }

        $tipo = 'pronabec2021E';

        $constancia_generada = Constancia::where('tipo', $tipo)->where('receptor_id', $alumno->getId())->where('receptor_type', get_class($alumno))->first();

        if ($constancia_generada) {
            return redirect('/constancias/verificar/' . $constancia_generada->uuid);
        }

        $resultados = DB::connection('sqlsrv')->select('EXEC sga.kw_pronabec_consulta_habilitado ?,?', ['2020-1', $alumno->getId()]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        $resultado = $resultados->first();

        $numero = Constancia::where('tipo', $tipo)->get()->count();

        $constancia = Constancia::create([
            'uuid' => Uuid::uuid(),
            'codigo' => 'C' . config('settings.semestre') . '-' . $tipo . '-' . Carbon::now()->timestamp,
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

        /*
        $constancia = Constancia::create([
            'uuid' => Uuid::uuid(),
            'codigo' => 'C' . config('settings.semestre') . '-' . $tipo . '-' . Carbon::now()->timestamp,
            'numero' => $numero + 1,
            'tipo' => $tipo,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user()->getId(),
            'emisor_type' => get_class(user())
        ]);
        $pdf = PDF::loadView('certificaciones.alumno.pronabec_especial', compact('resultado', 'alumno', 'constancia'))
            ->save(storage_path('app/public/constancias/' . $tipo . '/' . $constancia->codigo . '.pdf'));

            */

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
            'codigo' => 'C' . config('settings.semestre') . '-' . $tipo . '-' . Carbon::now()->timestamp,
            'numero' => $numero + 1,
            'tipo' => $tipo,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user()->getId(),
            'emisor_type' => get_class(user())
        ]);
        $pdf = PDF::loadView('certificaciones.alumno.pronabec_antiguo', compact('resultado', 'alumno', 'constancia'))
            ->save(storage_path('app/public/constancias/' . $tipo . '/' . $constancia->codigo . '.pdf'));
        // return view('pages.alumno.constancia', compact('resultados', 'nombre', 'dni', 'codigo', 'Escuela', 'titulo', 'alumno'));

        return redirect('/constancias/verificar/' . $constancia->uuid);
    }
}
