<?php

namespace App\Http\Controllers\Api\Trabajador;

use App\Models\Sga\Departamento\NotificacionIncumplimiento;
use App\Models\Sga\RecomendacionSilabo;
use App\Silabo;
use App\Trabajador;
use App\Traits\AsignaVariables;
use App\Http\Requests\TrabajadorRequest as Request;
use DB;
use App\Http\Controllers\Controller;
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
                $notificacion->mensaje = utf8_encode($notificacion->mensaje);
                return $notificacion;
            });
            $carga->recomendacion=RecomendacionSilabo::select('id','problema','solucion')->where('CursoProgramado',$carga->curso_programado_id)
                ->first();
            if($carga->recomendacion){
                $carga->recomendacion->problema= utf8_encode($carga->recomendacion->problema);
                $carga->recomendacion->solucion= utf8_encode($carga->recomendacion->solucion);
            }else{
                $carga->recomendacion=(object)[
                    'problema'=>'',
                    'solucion'=>''
                ];
            }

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
