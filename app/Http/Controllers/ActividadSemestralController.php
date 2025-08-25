<?php

namespace App\Http\Controllers;

use App\ActividadSemestral;
use App\DepartamentoAcademico;
use App\Semestre;
use PDF;
use DB;
use App\Http\Requests\TrabajadorRequest as Request;
use App\CursoProgramado;
use App\Trabajador;

use App\Http\Requests;

class ActividadSemestralController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexDepartamento()
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = $this->listarSemestres();
        return view('app.actividad_semestral.index', compact('departamentos', 'semestres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, Trabajador $trabajador)
    {
        if (user()->esConsultas()) {
            abort(403);
        }
        $semestre = $this->inicializarSemestre($request);
        //  $semestre = '2023-1';
        $cursos = collect(DB::connection('sqlsrv')->select('kw_docente_carga_horas_reales ?,?,?,?,?,?', array(
            '01',
            $trabajador->DepartamentoAcademico,
            $semestre,
            'C',
            $trabajador->Trabajador,
            'N'
        )));
        //  dd($cursos);

        $cargas = CursoProgramado::where('TrabajadorTeoria', $trabajador->Trabajador)->where('Semestre', $semestre)
            ->whereIn('tipo', ['N', 'P'])
            ->get();

        $cargas->map(function ($curso) {
            return $curso->datoscurso;
        });
        $cargas = $cargas->pluck('datoscurso');

        if (request()->has('ajax')) {
            //dd(ActividadSemestral::where('trabajador_id', $trabajador->getId())->get());
            $actividad = ActividadSemestral::where('semestre', $semestre)->where('trabajador_id', $trabajador->getId())->first();
            $actividad_json = json_decode($actividad->contenido);
            if (!isset($actividad_json->actividad->grupos_interes)) {
                $actividad_json->actividad->grupos_interes = [];
                $actividad_json->actividad->horas->horas_grupos_interes = 0;
                $actividad_json->actividad->grupo_interes = '';
            }
            $actividad->contenido = json_encode($actividad_json);
            return $actividad;
        }
        return view('pages.trabajador.actividad_semestral.create', compact('trabajador', 'cursos', 'actividades', 'cargas', 'semestre'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, Request $request)
    {
        if (user()->esConsultas()) {
            abort(403);
        }
        $semestre = $this->inicializarSemestre($request);
        //$semestre = '2022-2';

        ActividadSemestral::where('semestre', $semestre)->where('trabajador_id', $trabajador->getId())->delete();
        $actividad = ActividadSemestral::create([
            'trabajador_id' => $trabajador->getId(),
            'semestre' => $semestre,
            'contenido' => json_encode($request->all()),
        ]);

        return $actividad;
    }

    /**
     * Display the specified resource.
     *
     * @param Trabajador $trabajador
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Trabajador $trabajador, $id)
    {
        $semestre = $this->inicializarSemestre($request);

        $actividad_semestre = ActividadSemestral::where('trabajador_id', $trabajador->getId())->where('semestre', $semestre)->orderBy('created_at', 'DESC')->firstOrFail();
        //$semestre = $actividad_semestre->semestre;
        $cursos = collect(DB::connection('sqlsrv')->select('kw_docente_carga ?,?,?,?,?,?', array(
            '01',
            $trabajador->DepartamentoAcademico,
            $semestre,
            'C',
            $trabajador->Trabajador,
            'N'
        )));
        //dd($cursos);
        $cargas = CursoProgramado::where('TrabajadorTeoria', $trabajador->Trabajador)->where('Semestre', $semestre)
            ->whereIn('tipo', ['N', 'P'])
            ->get();

        $cargas->map(function ($curso) {
            return $curso->datoscurso;
        });
        
        $cargas = $cargas->pluck('datoscurso');
        $actividad_semestre = collect(json_decode($actividad_semestre->contenido));
        $actividad_semestre = $actividad_semestre['actividad'];


        $horas = 0;
        foreach ($actividad_semestre->horas as $hora) {
            $horas = $horas + $hora;
        }

        if (request()->has('ajax')) {
            return ActividadSemestral::findOrFail($id);
        }
        //return view('pages.trabajador.actividad_semestral.show', compact('trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre'));
        return PDF::loadView('pages.trabajador.actividad_semestral.show', compact('semestre', 'trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre'))->setPaper('a3')->setOrientation('portrait')->stream();
    }
    
    public function revisar(Request $request, Trabajador $trabajador, $actividad)
    {
        $actividad_semestre = ActividadSemestral::findOrFail($actividad);
        $semestre = $actividad_semestre->semestre;
        //$semestre = $actividad_semestre->semestre;
        $cursos = collect(DB::connection('sqlsrv')->select('kw_docente_carga ?,?,?,?,?,?', array(
            '01',
            $trabajador->DepartamentoAcademico,
            $semestre,
            'C',
            $trabajador->Trabajador,
            'N'
        )));
        //dd($cursos);
        $cargas = CursoProgramado::where('TrabajadorTeoria', $trabajador->Trabajador)->where('Semestre', $semestre)
            ->whereIn('tipo', ['N', 'P'])
            ->get();

        $cargas->map(function ($curso) {
            return $curso->datoscurso;
        });
        
        $cargas = $cargas->pluck('datoscurso');
        $actividad_semestre = collect(json_decode($actividad_semestre->contenido));
        $actividad_semestre = $actividad_semestre['actividad'];


        $horas = 0;
        foreach ($actividad_semestre->horas as $hora) {
            $horas = $horas + $hora;
        }

        if (request()->has('ajax')) {
            return ActividadSemestral::findOrFail($id);
        }
        //return view('pages.trabajador.actividad_semestral.show', compact('trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre'));
        return PDF::loadView('pages.trabajador.actividad_semestral.show', compact('semestre', 'trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre'))->setPaper('a3')->setOrientation('portrait')->stream();
    }
    public function historial(Request $request, Trabajador $trabajador, $id)
    {
        // Find the activity (include deleted)
        $actividad_semestre = ActividadSemestral::withTrashed()->findOrFail($id);
        $actividad = $actividad_semestre;

        
        $semestre = $actividad_semestre->semestre;
        $cursos = collect(DB::connection('sqlsrv')->select('kw_docente_carga ?,?,?,?,?,?', array(
            '01',
            $trabajador->DepartamentoAcademico,
            $semestre,
            'C',
            $trabajador->Trabajador,
            'N'
        )));
        //dd($cursos);
        $cargas = CursoProgramado::where('TrabajadorTeoria', $trabajador->Trabajador)->where('Semestre', $semestre)
            ->whereIn('tipo', ['N', 'P'])
            ->get();

        $cargas->map(function ($curso) {
            return $curso->datoscurso;
        });

        $cargas = $cargas->pluck('datoscurso');
        $actividad_semestre = collect(json_decode($actividad_semestre->contenido));

        $actividad_semestre = $actividad_semestre['actividad'];


        $horas = 0;
        foreach ($actividad_semestre->horas as $hora) {
            $horas = $horas + $hora;
        }

        if (request()->has('ajax')) {
            return ActividadSemestral::findOrFail($id);
        }

        // Created at en formato para nombre de archivo
        $timestamp = $actividad->created_at->format('Ymd-Hi');
        //return view('pages.trabajador.actividad_semestral.show', compact('trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre'));
        return PDF::loadView('pages.trabajador.actividad_semestral.historial', 
        compact('semestre', 'trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre','actividad'))
        ->setPaper('a3')->setOrientation('portrait')
        ->stream('Actividad Semestral - Historial - '.$trabajador->NombreCompleto.' - '.$semestre. ' . ' . $timestamp .'.pdf');
    }

    public function showAll(Request $request, Semestre $semestre)
    {
        $actividades = collect(DB::select('SELECT trabajador_id, MAX(semestre) AS semestre, MAX(id) AS id FROM actividad_semestrals 
WHERE deleted_at IS NULL
GROUP BY trabajador_id'));
        $actividades_semestre = ActividadSemestral::whereIn('id', $actividades->pluck('id'))->paginate(25);

        foreach ($actividades_semestre as $key => $actividad_semestre) {
            $actividad_semestre->cursos = collect(DB::connection('sqlsrv')->select('kw_docente_carga ?,?,?,?,?,?,?', array(
                '01',
                $actividad_semestre->trabajador->DepartamentoAcademico,
                config('settings')->semestre,
                'C',
                $actividad_semestre->trabajador->Trabajador,
                'N',
                $request->get('filtro')
            )));
            //dd($cursos);
            $actividad_semestre->cargas = CursoProgramado::where('TrabajadorTeoria', $actividad_semestre->trabajador->Trabajador)->where('Semestre', config('settings')->semestre)
                ->whereIn('tipo', ['N', 'P'])
                ->get();

            $actividad_semestre->cargas->map(function ($curso) {
                return $curso->datoscurso;
            });

            $docente = $actividad_semestre->trabajador;
            $cursos = $actividad_semestre->cursos;
            $cargas = $actividad_semestre->cargas;
            $actividad_semestre->cargas = $actividad_semestre->cargas->pluck('datoscurso');
            $actividades_semestre[$key] = collect(json_decode($actividad_semestre->contenido));
            $actividades_semestre[$key] = $actividades_semestre[$key]['actividad'];
            $actividad_semestre = $actividades_semestre[$key];
            $actividad_semestre->trabajador = $docente;
            $actividad_semestre->cursos = $cursos;
            $actividad_semestre->cargas = $cargas;

            $actividad_semestre->horas_sum = 0;
            foreach ($actividad_semestre->horas as $hora) {
                $actividad_semestre->horas_sum = $actividad_semestre->horas_sum + $hora;
            }
        }

        //return view('pages.trabajador.actividad_semestral.show', compact('trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre'));
        return PDF::loadView('pages.trabajador.actividad_semestral.show_all', compact('actividades_semestre'))->setPaper('A3')
        ->setOrientation('portrait')->stream();
    }

    public function showDepartamento(Request $request, $departamento)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->inicializarSemestre($request);
        $docentes = $departamento->trabajadores()->where('Dedicacion', '!=', 'JP')->get();

        $filtro = $request->get('filtro');

        switch ($filtro) {
            case 1:
                $docentes = $departamento->trabajadores()->where('Condicion', '01')->where('Categoria', '!=', '04')->get();
                break;
            case 2:
                $docentes = $departamento->trabajadores()->where('Condicion', '02')->where('Categoria', '!=', '04')->get();
                break;
            case 3:
                $docentes = $departamento->trabajadores()->where('Categoria', '04')->get();
                break;
            case 4:
                $docentes = $departamento->trabajadores()->get();
                break;
            default;
                $docentes = collect([]);
                break;
        }
        $docentes = CursoProgramado::where('Semestre', $semestre)->whereIn('TrabajadorTeoria', $docentes->pluck('Trabajador'))->select('TrabajadorTeoria as Trabajador')->get();
        $actividades = ActividadSemestral::select('trabajador_id', DB::raw('MAX(semestre) AS semestre'), DB::raw('MAX(id) AS id'))
            ->whereIn('trabajador_id', $docentes->pluck('Trabajador'))->groupBy('trabajador_id')->get();
        $actividades_semestre = ActividadSemestral::whereIn('id', $actividades->pluck('id'))->get();

        foreach ($actividades_semestre as $key => $actividad_semestre) {
            $actividad_semestre->cursos = collect(DB::connection('sqlsrv')->select('kw_docente_carga ?,?,?,?,?,?', array(
                '01',
                $actividad_semestre->trabajador->DepartamentoAcademico,
                config('settings')->semestre,
                'C',
                $actividad_semestre->trabajador->Trabajador,
                'N'
            )));
            //dd($cursos);
            $actividad_semestre->cargas = CursoProgramado::where('TrabajadorTeoria', $actividad_semestre->trabajador->Trabajador)->where('Semestre', config('settings')->semestre)
                ->whereIn('tipo', ['N', 'P'])
                ->get();

            $actividad_semestre->cargas->map(function ($curso) {
                return $curso->datoscurso;
            });

            $docente = $actividad_semestre->trabajador;
            $cursos = $actividad_semestre->cursos;
            $cargas = $actividad_semestre->cargas;
            $actividad_semestre->cargas = $actividad_semestre->cargas->pluck('datoscurso');
            $actividades_semestre[$key] = collect(json_decode($actividad_semestre->contenido));
            $actividades_semestre[$key] = $actividades_semestre[$key]['actividad'];
            $actividad_semestre = $actividades_semestre[$key];
            $actividad_semestre->trabajador = $docente;
            $actividad_semestre->cursos = $cursos;
            $actividad_semestre->cargas = $cargas;

            $actividad_semestre->horas_sum = 0;
            foreach ($actividad_semestre->horas as $hora) {
                if (is_numeric($hora)) {
                    $actividad_semestre->horas_sum = $actividad_semestre->horas_sum + $hora;
                }
            }
        }

        //return view('pages.trabajador.actividad_semestral.show', compact('trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre'));
        return PDF::loadView('pages.trabajador.actividad_semestral.show_all', compact('actividades_semestre'))->setPaper('b3')->setOrientation('portrait')->stream();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
