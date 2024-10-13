<?php

namespace App\Http\Controllers\Web\Departamento;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Traits\AsignaVariables;

use App\Http\Requests;
use App\Http\Controllers\Controller;
// TODO - Queda desfasado desde 2023-1. Terminar de migrar a Web\CargaController
class CargaController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
        $this->middleware('carga_habilitada', ['only' => ['update', 'destroy', 'edit']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento)
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::select('Semestre')->get();
        return view('app.departamento.carga.index', compact('departamentos', 'semestres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($departamento, Request $request)
    {
        $semestre = $this->inicializarSemestreAdelantado($request);
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        
        if (!user()->departamentos->contains('id', $departamento->id)) {
            return abort(403);
        }

        $escuelas = Escuela::select('nombre', 'abreviatura', 'escuela_id')->where('activo', 1)->get();
        return view('app.departamento.carga.create', compact('escuelas', 'departamento', 'semestre'));
    }

    public function create_print($departamento, Request $request)
    {

        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->asignarVariable('semestre', config('settings.semestre'), $request);

        if (!user()->departamentos->contains('id', $departamento->id)) {
            return abort(403);
        }

        $con_alumnos = $this->asignarVariable('con_alumnos', 0, $request);
        $filtro_escuela = $this->asignarVariable('escuela_id', '', $request);
        $con_alumnos = $con_alumnos == 1 ? true : false;

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_departamento_obtener_carga ?,?', [$departamento->id, $semestre]));

        $cursos->map(function ($curso) use ($semestre) {
            $curso->Nombre = encode($curso->Nombre);
            $curso->nombre_escuela = encode($curso->nombre_escuela);
            $curso->abreviatura_escuela = encode($curso->abreviatura_escuela);
            $curso->ingresantes = (int)$curso->ingresantes;

            $curso->secciones = CursoProgramado::where('Semestre', $semestre)->where('Curso', $curso->Curso)
                ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->get();
            $curso->secciones->transform(function ($seccion) use ($curso, $semestre) {
                $grupos = CursoProgramadoGrupo::where('Semestre', $semestre)->where('Curso', $curso->Curso)
                    ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                    ->where('Seccion', $seccion->Seccion)
                    ->get();
                $grupos->transform(function ($grupo) {
                    $trabajador = Trabajador::find($grupo->Trabajador);
                    $grupo->Nombredocente = $trabajador ? encode($trabajador->NombreCompleto) : '---';
                    return $grupo;
                });
                $seccion->grupos = $grupos;
                $seccion->longitud = $grupos->count();
                $seccion->nombre_docente = encode($seccion->Nombredocente);
                return $seccion;
            });

            $curso->longitud = $curso->secciones->sum('longitud');
            return $curso;
        });
        $escuelas = Escuela::select('nombre', 'abreviatura', 'escuela_id')->where('activo', 1)->get();

        if ($filtro_escuela != '') {
            $cursos = $cursos->whereLoose('Escuela', $filtro_escuela);
        }
        return PDF::loadView('app.departamento.carga.create_print', compact('escuelas', 'departamento', 'semestre', 'cursos', 'con_alumnos'))
            ->setOrientation('landscape')->stream('Carga académica por curso - ' . $departamento->nombre . ' - ' . $semestre . '.pdf');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param Trabajador $trabajador
     * @return \Illumshow.blade.phpinate\Http\Response
     * @internal param int $id
     */
    public function show($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $filtro = $request->get('filtro');
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $docentes = collect(DB::connection('sqlsrv')->select('kw_reporte_carga_siga_old ?,?,?,?,?,?,?', [
            '01', $departamento->id,
            $semestre, 'A', '', 'N', $filtro
        ]))->groupBy('trabajador');

        $docentes->transform(function ($docente) {
            return $docente->groupBy('codigo');
        });

        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.carga.print', compact('docentes', 'departamento', 'semestre'))
                ->stream('Carga académica - ' . $departamento->nombre . ' - ' . $semestre . '.pdf');
        }
        return view('app.departamento.carga.show', compact('docentes', 'departamento', 'semestre', 'filtro'));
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
     *' '=>* @param  \Illuminate\Http\Request $request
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

    public function prepararCambioCarga()
    {
        $this->authorizeForUser(user(), 'cambiarDocenteEnCarga', DepartamentoAcademico::class);
        
        $departamentos = user()->departamentos;

        $semestres = Semestre::orderBy('Semestre', 'DESC')->get();
        $docentes = $departamentos->load(['trabajadores' => function ($q){
            return $q->select('Trabajador', DB::raw('TRIM(NombreCompleto) as NombreCompleto'), 'DepartamentoAcademico')->where(DB::raw("TRIM(NombreCompleto)"), '!=', '');
        }]);
        $docentes = $departamentos->pluck('trabajadores')->flatten()->sortBy('NombreCompleto');

        return view('app.departamento.carga.cambios.index', compact('docentes', 'semestres'));
    }
    public function ejecutarCambioCarga(Request $request)
    {
        $this->authorizeForUser(user(), 'cambiarDocenteEnCarga', DepartamentoAcademico::class);

        $this->validate($request, [
            'docente_original' => 'required',
            'docente_nuevo' => 'required'
        ]);

        DB::connection('sqlsrv')->update('EXEC spIT_CARecodificarDocente_nuevo ?, ?, ?, ?', [
            $request->has('sede') ? $request->get('sede') : '01',
            $request->has('semestre') ? $request->get('semestre') : config('settings.semestre'),
            $request->get('docente_original'),
            $request->get('docente_nuevo')
        ]);
        
        return back();
    }
}
