<?php

namespace App\Http\Controllers\Api\Escuela;

use App\CargaLectiva;
use App\Escuela;
use App\Models\Sga\Horario;
use Carbon\Carbon;
use DB;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ValidacionHorarioController extends Controller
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
    public function show(Escuela $escuela, $horario, Request $request)
    {
        $horario = Horario::findOrFail($horario);


        $cruces = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_cruces_alumno_curso ?,?,?,?,?',
            [$escuela->escuela_id, $request->get('curso'), $request->get('seccion'), $request->get('curricula'), $horario->semestre]));

        $cruces->map(function ($cruce) {
            $cruce->curso = encode($cruce->curso);
            $cruce->alumno = encode($cruce->alumno);
            $hora_inicio = Carbon::parse($cruce->hora_inicio);
            $cruce->hora_inicio = $hora_inicio ? $hora_inicio->format('h:i A') : '--';
            $hora_fin = Carbon::parse($cruce->hora_fin);
            $cruce->hora_fin = $hora_fin ? $hora_fin->format('h:i A') : '--';
            return $cruce;
        });

        $cruces = $cruces->groupBy('alumno_id');

        return compact('cruces');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Escuela $escuela
     * @param $horario
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Escuela $escuela, $horario)
    {

        $horario = Horario::findOrFail($horario);
        if ($horario->escuela_id != $escuela->id) {
            abort(403, 'No puede modificar otro horario');
        }
        $cruces_por_curso = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_cruces_horario_curso ?,?', [$escuela->escuela_id, $horario->semestre]));
        $cruces_por_curso->map(function ($cruce) {
            $cruce->curso = encode($cruce->curso);
            $cruce->porcentaje_cruces = round(($cruce->cruces * 100 / $cruce->alumnos), 2);
            $cruce->cruces = (int)$cruce->cruces;
            return $cruce;
        });

        return ['cruces' => $cruces_por_curso];

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param Escuela $escuela
     * @param $horario
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Request $request, Escuela $escuela, $horario)
    {
        $snapshot = $request->get('datos');
        $horario = Horario::findOrFail($horario);
        $horario->update([
            'validado' => true,
            'validador_id' => user()->getId(),
            'validador_type' => get_class(user()),
            'fecha_validacion' => Carbon::now(),
            'snapshot' => decode(json_encode($snapshot))
        ]);

        CargaLectiva::where('Semestre', $horario->semestre)->where('Escuela', $escuela->escuela_id)->update([
            'modificable' => 0
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param Escuela $escuela
     * @param $horario
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Escuela $escuela, $horario)
    {
        $horario = Horario::findOrFail($horario);

        if ($horario->escuela_id != $escuela->id) {
            abort(403, 'No puede modificar otro horario');
        }

        CargaLectiva::where('Semestre', $horario->semestre)->where('Escuela', $escuela->escuela_id)->update([
            'modificable' => 1
        ]);

        $horario->delete();

        return redirect()->route('escuela.validacion_horario.index', $escuela);
    }
}
