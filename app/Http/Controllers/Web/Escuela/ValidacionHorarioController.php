<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Models\Sga\Horario;
use App\Traits\Utils;
use App\Http\Requests\EscuelaRequest as Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ValidacionHorarioController extends Controller
{
    use Utils;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        // $escuela->horario();
        $escuela->horario();
        $horarios = $escuela->horarios()->orderBy('semestre','desc')->get();
        return view('app.escuela.horario.validacion.index', compact('escuela','horarios'));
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

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Escuela $escuela
     * @param Horario $horario
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Escuela $escuela, $horario, Request $request)
    {
        $horario = Horario::findOrFail($horario);

        if ($horario->escuela_id != $escuela->id) {
            abort(403, 'No puede modificar otro horario');
        }

        $minimos_por_ciclo = $escuela->minimo_alumnos_por_ciclo()->where('semestre', $horario->semestre)->orderBy('ciclo_minimo', 'asc')->get();

        $minimos_por_ciclo->transform(function ($minimo) {
            $minimo->ciclo_minimo_romano = $this->numberToRomanRepresentation($minimo->ciclo_minimo);
            $minimo->ciclo_maximo_romano = $this->numberToRomanRepresentation($minimo->ciclo_maximo);
            return $minimo;
        });

        $texto_minimos = '';
        foreach ($minimos_por_ciclo as $minimo) {
            $rango = 'Desde ' . $minimo->ciclo_minimo_romano . ' ciclo hasta ' .
                $minimo->ciclo_maximo_romano . ' ciclo: <br>';

            if ($minimo->ciclo_minimo == $minimo->ciclo_maximo) {
                $rango = 'En ' . $minimo->ciclo_maximo_romano . ' ciclo: <br>';
            }

            $numero_minimo = $minimo->alumnos_requeridos . ' (' . $minimo->alumnos_requeridos_minimos . ') alumnos.';
            if ($minimo->alumnos_requeridos == $minimo->alumnos_requeridos_minimos) {
                $numero_minimo = $minimo->alumnos_requeridos . ' alumnos.';
            }

            $bloque = '<span style=\'white-space: nowrap\'>' . $rango . $numero_minimo . '</span><br>';
            $texto_minimos = $texto_minimos . $bloque;
        }

        return view('app.escuela.horario.validacion.edit', compact('escuela', 'horario', 'texto_minimos'));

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
