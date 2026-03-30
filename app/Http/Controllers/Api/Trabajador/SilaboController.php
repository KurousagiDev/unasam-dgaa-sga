<?php

namespace App\Http\Controllers\Api\Trabajador;

use App\CursoProgramado;
use App\Models\Sga\Departamento\NotificacionIncumplimiento;
use App\Models\Sga\RecomendacionSilabo;
use App\Silabo;
use App\Trabajador;
use App\Traits\AsignaVariables;
use App\Http\Requests\TrabajadorRequest as Request;
use DB;
use App\Http\Controllers\Controller;
use App\Models\Sga\Sumilla;
use App\Models\Sga\SumillaCapacidad;
use App\Models\Sga\SumillaProblema;
use App\Models\Sga\Unidad;

use function foo\func;

class SilaboController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Trabajador $trabajador
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $cargas = DB::connection('sqlsrv')->select('EXEC sga.kw_trabajador_silabo_index ?,?', [
            $semestre, $trabajador->Trabajador
        ]);
        $cargas = $this->convierteConsultaAObjeto($cargas);

        $cargas->map(function ($carga) use ($semestre, $trabajador) {
            $carga->silabo = Silabo::where([
                'escuela_id' => $carga->curso->escuela->id,
                'curricula' => $carga->curso->curricula,
                'curso' => trim($carga->curso->codigo),
                'seccion' => $carga->seccion,
                'semestre' => $semestre
            ])->select('slug', 'id')->first();
            $carga->tiene_silabo = !!$carga->silabo;
            $carga->notificaciones = NotificacionIncumplimiento::select('id', 'mensaje')->where('trabajador_id', $trabajador->Trabajador)
                ->where('semestre', $semestre)->where('motivo_notificacion', 'silabo_competencias')->where('curso_programado_id', $carga->curso_programado_id)->get();
            $carga->notificaciones->map(function ($notificacion) {
                $notificacion->mensaje = encode($notificacion->mensaje);
                return $notificacion;
            });
            $carga->recomendacion = RecomendacionSilabo::select('id', 'problema', 'solucion')->where('CursoProgramado', $carga->curso_programado_id)
                ->first();
            if ($carga->recomendacion) {
                $carga->recomendacion->problema = encode($carga->recomendacion->problema);
                $carga->recomendacion->solucion = encode($carga->recomendacion->solucion);
            } else {
                $carga->recomendacion = (object)[
                    'problema' => '',
                    'solucion' => ''
                ];
            }

            $carga->alternativas = DB::connection('sqlsrv')->select('EXEC sga.kw_trabajador_silabo_alternativas_copiar ?', [$carga->curso_programado_id]);
            $carga->alternativas = $this->convierteConsultaAObjeto($carga->alternativas);

            return $carga;
        });

        return compact('semestre', 'cargas');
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function copiar(Trabajador $trabajador, $alternativa, Request $request)
    {


        
        $carga_alternativa = CursoProgramado::findOrFail($alternativa);
        $carga_nueva = CursoProgramado::findOrFail($request->get('curso_programado_id'));
       
        if (!!$carga_nueva->silaboCompetencia) {
            return response([
                'message' => 'Ya existe un silabo guardado, pase a editarlo'
            ], 401);
        }

        $silabo = $carga_alternativa->silaboCompetencia;


        /** Sumilla */
        $sumilla_nueva = Sumilla::create($silabo->sumilla->toArray());
        foreach ($silabo->sumilla->sumilla_capacidades as $capacidad) {
            $capacidad->sumilla_id = $sumilla_nueva->id;
            SumillaCapacidad::create($capacidad->toArray());
        }
        foreach ($silabo->sumilla->sumilla_problemas as $problema) {
            $problema->sumilla_id = $sumilla_nueva->id;
            SumillaProblema::create($problema->toArray());
        }


        /**Silabo */
        $silabo_nuevo = \App\Models\Sga\Silabo::create([
            'sumilla_id' => $sumilla_nueva->id,
            'consejeria' => $silabo->consejeria,
            'investigacion' => $silabo->investigacion,
            'responsabilidad' => $silabo->responsabilidad,
            'duracion_id' => $silabo->duracion_id,
            'CursoProgramado' => $carga_nueva->CursoProgramado
        ]);

        /** Unidades */
        foreach ($silabo->unidades as $unidad) {
            $unidad->silabo_id = $silabo_nuevo->id;
            $unidad_nueva = $silabo_nuevo->unidades()->create($unidad->toArray());
            foreach ($unidad->semanas as $semana) {
                $semana_nueva = $unidad_nueva->semanas()->create($semana->toArray());
            }
        }

        foreach ($silabo->bibliografias as $bibliografia) {
            $silabo_nuevo->bibliografias()->create([
                'tipoReferencia' => $bibliografia->tipoReferencia,
                'referenciaelectronica' => $bibliografia->referenciaelectronica,
                'referencia' => $bibliografia->referencia
            ]);
        }

        return response([
            'msg' => 'Sílabo copiado correctamente'
        ], 200);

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
     * @param Trabajador $trabajador
     * @param Silabo $silabo
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function destroy(Trabajador $trabajador, $silabo)
    {
        $silabo = Silabo::find($silabo);
        $silabo->delete();
    }
}
