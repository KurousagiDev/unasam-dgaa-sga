<?php

namespace App\Http\Controllers\Web\Indicadores;

use App\DepartamentoAcademico;
use App\Formula;
use App\Silabo;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CumplimientoSGAController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $departamentos = DepartamentoAcademico::all();
        return view('app.indicadores.cumplimiento_sga.index', compact('departamentos'));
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
     * @param  string $semestre
     * @return \Illuminate\Http\Response
     */
    public function show($semestre, Request $request)
    {
        $cantidad = $this->asignarVariable('cantidad', 50, $request);
        $trabajadores = Trabajador::conCarga($semestre)
            ->select('Trabajador.DepartamentoAcademico', 'Trabajador.Trabajador',
                'Trabajador.Trabajador as codigo', 'Trabajador.NombreCompleto')
            ->where('DepartamentoAcademico', $request->get('departamento'))
            ->distinct()->get()->take($cantidad);
        $fecha_fin = $this->asignarVariable('fecha_fin', Carbon::now(), $request);
        $trabajadores->map(function ($trabajador) use ($semestre, $fecha_fin) {
            $trabajador->NombreCompleto = utf8_encode($trabajador->NombreCompleto);
            $trabajador->departamento = $trabajador->departamento ? $trabajador->departamento->nombre : '--No encontrado--';
            $trabajador->legajo = $trabajador->docente($semestre)->select('id')->where('created_at', '<=', $fecha_fin)->first();
            $trabajador->actividad_semestral = $trabajador->actividad_semestral($semestre)->withTrashed()->select('id')->where('created_at', '<=', $fecha_fin)->first();
            $trabajador->cursos = $trabajador->cursoprogramado($semestre)
                ->select('CursoProgramado.CursoProgramado', 'CursoProgramado.Escuela', 'CursoProgramado.Curricula', 'CursoProgramado.Curso', 'CursoProgramado.Seccion', 'CursoProgramado.Semestre')
                ->get();
            $trabajador->cursos->map(function ($curso) use ($semestre, $fecha_fin) {
                $silabo = Silabo::where([
                    'escuela_id' => $curso->Escuela,
                    'curricula' => $curso->Curricula,
                    'curso' => trim($curso->Curso),
                    'seccion' => $curso->Seccion,
                    'semestre' => $semestre
                ])->select('slug', 'id')->first();
                $silabo_competencias = $curso->silaboCompetencia()->first() ? true : false;
                $curso->silabo = !!$silabo || !!$silabo_competencias;
                $curso->tiene_competencias = !!$silabo_competencias;
                $curso->formula = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', '0')->where('created_at', '<=', $fecha_fin)->first() ? true : false;
                $curso->notas = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', '0')->where('modificado', 1)->where('created_at', '<=', $fecha_fin)->first() ? true : false;
                return $curso;
            });
            $trabajador->silabo = collect([
                'total' => $trabajador->cursoprogramado($semestre)->count(),
                'formulas' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->formula == true;
                })->count(),
                'notas' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->notas == true;
                })->count(),
                'silabos' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->silabo == true;
                })->count(),
                'competencias' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->tiene_competencias == true;
                })->count(),
            ]);
            return $trabajador;
        });

        return $trabajadores;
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
