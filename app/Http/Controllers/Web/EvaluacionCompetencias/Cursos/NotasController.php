<?php

namespace App\Http\Controllers\Web\EvaluacionCompetencias\Cursos;

use App\Alumno;
use App\CursoProgramado;
use App\Formula;
use App\Http\Controllers\TrabajadorNotaController;
use App\Models\EvaluacionCompetencias\Indicador;
use App\Models\EvaluacionCompetencias\Nota;
use App\Rendimiento;
use App\Trabajador;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class NotasController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        return view('evaluacion_competencias.trabajador.cursos.notas', compact('trabajador'));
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Trabajador $trabajador, $carga)
    {
        $curso = CursoProgramado::findOrFail($carga);
        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_notas_listar_alumnos ?', [$curso->CursoProgramado]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);
        $indicadores = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_notas_listar_indicadores ?', [$curso->CursoProgramado]);
        $indicadores = $this->convierteConsultaAObjeto($indicadores);
        $indicadores = $indicadores->groupBy('capacidad_id')->values();
        $notas = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_notas_listar_notas ?', [$curso->CursoProgramado]);
        $notas = $this->convierteConsultaAObjeto($notas);
        $notas->map(function ($n) {
            return $n->valor = (int)$n->valor;
        });
        //$notas = $notas->pluck('valor','nota');

        return view('evaluacion_competencias.trabajador.cursos.notas.show', compact('curso', 'alumnos', 'indicadores', 'notas','trabajador'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador, $carga)
    {
        $curso = CursoProgramado::findOrFail($carga);
        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_notas_listar_alumnos ?', [$curso->CursoProgramado]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);
        $indicadores = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_notas_listar_indicadores ?', [$curso->CursoProgramado]);
        $indicadores = $this->convierteConsultaAObjeto($indicadores);
        $indicadores = $indicadores->groupBy('capacidad_id')->values();
        $notas = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_notas_listar_notas ?', [$curso->CursoProgramado]);
        $notas = $this->convierteConsultaAObjeto($notas);
        $notas->map(function ($n) {
            return $n->valor = (int)$n->valor;
        });
        $notas = $notas->pluck('valor','nota');

        return view('evaluacion_competencias.trabajador.cursos.notas.edit', compact('curso', 'alumnos', 'indicadores', 'notas','trabajador'));
    }

    public function edit2(Trabajador $trabajador, $cursoProgramado)
    {
        $formulas = Formula::where('curso_programado_id', $cursoProgramado)->lists('id');
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();
        $notas_controller = new TrabajadorNotaController();
        $curso = CursoProgramado::find($cursoProgramado);
        if (guard() == 'docente') {
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        if ($curso->acta) {
            if ($curso->acta->imprimir) {
                return response(['No puede modificar esta acta'], 403);
            }
        }

        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');

        $alumnos = Alumno::whereIn('Alumno', $alumnos)->orderBy('NombreCompleto')->get();

        $variables = Formula::where('curso_programado_id', $cursoProgramado)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
        });

        if ($notas_bd->count() == 0) {
            $notas_bd = $notas_controller->insertNotas($cursoProgramado, $alumnos, $formulas);
        }

        $notas = json_encode($notas_controller->getNotas($alumnos, $variables, $notas_bd));

        return view('evaluacion_competencias.trabajador.cursos.notas.edit', compact('curso', 'semestre', 'variables', 'alumnos', 'notas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Trabajador $trabajador, $carga)
    {
        $notas = $request->get('notas');
        $indicadores = Indicador::where('curso_programado_id', $carga)->get();
        foreach ($indicadores as $indicador) {
            $indicador->notas()->delete();
        }
        foreach ($notas as $nota) {
           if(!$nota['valor']){
               continue;
           }
          Nota::create($nota);
        }

        return back();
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
}
