<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\CursoProgramado;
use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;

class AlumnoSilaboController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno, Requests\MatriculaRequest $request)
    {
        $semestres = $alumno->rendimientosSinCurricula()->where('Rendimiento.TipoAprobado', 'M')
            ->join('Semestre', 'Semestre.Semestre', '=', 'Rendimiento.Semestre')
            ->select('Semestre.orden', 'Rendimiento.Semestre', 'Rendimiento.Escuela', 'Rendimiento.Curricula', 'Rendimiento.Curso', 'Rendimiento.Seccion', 'Rendimiento.Grupo')
            ->orderBy('Semestre.orden', 'desc')->get();

        $semestres->map(function ($curso) {
            $curso->silabo = Silabo::where([
                'escuela_id' => $curso->Escuela,
                'curricula' => $curso->Curricula,
                'curso' => trim($curso->Curso),
                'seccion' => $curso->Seccion,
                'semestre' => $curso->Semestre
            ])->first();

            $curso->CursoProgramado=CursoProgramado::select('CursoProgramado','Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
                'tipo', 'Capacidad', 'modificable', 'programador_id')->where([
                'Escuela'=>$curso->Escuela,
                'Curricula'=>$curso->Curricula,
                'Curso'=>trim($curso->Curso),
                'Seccion'=>$curso->Seccion,
                'Semestre'=>$curso->Semestre
            ])->with(['silaboCompetencia' => function ($a) {
                $a->select('id', 'CursoProgramado','valido');//->where('valido','1');
            }])->first();

            $curso->datos_curso = $curso->curso()->select('Curso', 'Nombre')->first();

            if ($curso->datos_curso) {
                $curso->datos_curso->Nombre = utf8_encode($curso->datos_curso->Nombre);
            }


            return $curso;
        });

        $semestres = $semestres->groupBy('Semestre');

        return view('app.alumno.silabo.index', compact('semestres', 'alumno'));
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
     * @param Alumno $alumno
     * @param Silabo $silabo
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Alumno $alumno, Silabo $silabo)
    {
        return;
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
