<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Alumno;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class VerificacionController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
        $semestres = $alumno->rendimientosSinCurriculaSinSemestre()->select('Rendimiento.Semestre as semestre', 'Escuela.Descripcion as escuela')
            ->join('Escuela', 'Escuela.Escuela', '=', 'Rendimiento.Escuela')
            ->distinct()->get();

        $semestres->map(function ($semestre) use ($alumno) {
            $matriculas = $alumno->matriculas()->with('validador', 'verificador')->get();
            $estado = $matriculas->whereLoose('semestre', $semestre->semestre)->first();
            $semestre->estado = $estado ?: (object)['verificador' => (object)['NombreCompleto' => '--'], 'validador' => (object)['NombreCompleto' => '--']];
            $semestre->estado->nombre_verificador = utf8_encode($semestre->estado->verificador ? $semestre->estado->verificador->NombreCompleto : '--');
            $semestre->estado->nombre_validador = utf8_encode($semestre->estado->validador ? $semestre->estado->validador->NombreCompleto : '--');

            $semestre->seleccionado = false;
            $semestre->escuela = utf8_encode($semestre->escuela);

            unset($semestre->estado->verificador);
            unset($semestre->estado->validador);

            return $semestre;
        });
        $semestres = json_encode($semestres->groupBy('semestre'));

        return compact('semestres');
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
    public function show(Alumno $alumno, $semestre)
    {
        $cursos = $alumno->rendimientosSinCurriculaSinSemestre()
            ->select('Escuela', 'Curricula', 'Curso', 'Alumno as alumno_id',
                'Semestre as semestre', 'Seccion as seccion', 'Grupo as grupo', 'FechaRegistro as fecha_registro', 'UsuarioRegistro as usuario_registro')
            ->where('Semestre', $semestre)->get();

        $cursos->map(function ($curso) use ($alumno) {
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                    ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                    ->where('Semestre', '!=', '2017-0')
                    ->where('Semestre', '<', $curso->semestre)
                    ->count() + 1;
            $curso->fecha_registro = Carbon::parse($curso->fecha_registro)->format('d/m/Y H:m:i');
            $curso->nombre = utf8_encode($curso->curso ? $curso->curso->Nombre : '--');
            $curso->ciclo = utf8_encode($curso->curso ? $curso->curso->Ciclo : '--');
            $curso->creditos = $curso->curso ? $curso->curso->NumeroCreditos : '--';
            unset($curso->curso);
            return $curso;
        });

        return compact('cursos');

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
