<?php

namespace App\Http\Controllers\Web\Escuela;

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

class CargaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento)
    {
        $escuelas = user()->escuelas()->orderBy('nombre')->get();
        $semestres = Semestre::select('Semestre')->get();
        return view('app.escuela.carga.index', compact('escuelas', 'semestres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($escuela, Request $request)
    {
        if (!user()->administrador()) {
            abort(403);
        }
        $escuela = Escuela::findOrFail($escuela);
        $semestre = $this->asignarVariable('semestre', config('settings.semestre'), $request);

        if (!user()->escuelas->contains('id', $escuela->id)) {
            return back();
        }

        $escuelas = user()->escuelas()->select('escuelas.id', 'escuelas.nombre', 'escuelas.abreviatura', 'escuelas.escuela_id')->where('activo', 1)->get();
        return view('app.escuela.carga.create', compact('escuelas', 'escuela', 'semestre'));
    }

    public function create_print($escuela, Request $request)
    {

        $escuela = Escuela::findOrFail($escuela);
        $semestre = $this->asignarVariable('semestre', config('settings.semestre'), $request);

        if (!user()->escuelas->contains('id', $escuela->id)) {
            return abort(403);
        }

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_obtener_carga ?,?', [$escuela->id, $semestre]));
        $cursos->map(function ($curso) use ($semestre) {
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->nombre_escuela = utf8_encode($curso->nombre_escuela);
            $curso->abreviatura_escuela = utf8_encode($curso->abreviatura_escuela);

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
                    $grupo->Nombredocente = $trabajador ? utf8_encode($trabajador->NombreCompleto) : '---';
                    return $grupo;
                });
                $seccion->grupos = $grupos;
                $seccion->longitud = $grupos->count();
                $seccion->nombre_docente = utf8_encode($seccion->Nombredocente);
                return $seccion;
            });

            $curso->longitud = $curso->secciones->sum('longitud');
            return $curso;
        });
        $escuelas = Escuela::select('nombre', 'abreviatura', 'escuela_id')->where('activo', 1)->get();

        return PDF::loadView('app.escuela.carga.create_print', compact('escuelas', 'escuela', 'semestre', 'cursos'))
            ->setOrientation('landscape')->stream('Carga académica por curso - ' . $escuela->nombre . ' - ' . $semestre . '.pdf');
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
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $docentes = collect(DB::connection('sqlsrv')->select('kw_docente_carga ?,?,?,?,?,?', ['01', $departamento->id,
            $semestre, 'A', '', 'N']))->groupBy('trabajador');

        $docentes->transform(function ($docente) {
            return $docente->groupBy('codigo');
        });
        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.carga.print', compact('docentes', 'departamento', 'semestre'))
                ->stream('Carga académica - ' . $departamento->nombre . ' - ' . $semestre . '.pdf');
        }
        return view('app.departamento.carga.show', compact('docentes', 'departamento', 'semestre'));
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
}
