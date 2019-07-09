<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\CursoProgramado;
use App\Rendimiento;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AsistenciasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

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
        $semestre = Semestre::findOrFail($semestre);

        $cursos_matriculados = Rendimiento::cursosProgramados($alumno, $semestre)
            ->select('Rendimiento.Alumno', 'CursoProgramado.CursoProgramado', 'CursoProgramado.TrabajadorTeoria', 'Rendimiento.Escuela', 'Rendimiento.Curricula', 'Rendimiento.Curso', 'Rendimiento.Encuesta')
            ->distinct()->get();
        $cursos = CursoProgramado::joinRendimientos()
            ->where('Rendimiento.Alumno', $alumno->getId())->where('Rendimiento.Semestre', $semestre->Semestre)
            ->where('Rendimiento.Escuela', $alumno->Escuela)
            ->where('Rendimiento.TipoAprobado', 'M')->get();

        foreach ($cursos as $curso){
            $cronogramas =  $curso->cronogramas()->with(['clases.asistencias' => function ($query) use ($alumno) {
                return $query->where('alumno', $alumno->getId());
            }])->get();
            $curso->clases = collect();

            foreach ($cronogramas as $cronograma) {
                foreach ($cronograma->clases as $clase) {
                    $clase->sesion = $cronograma->numero_sesion;
                    $clase->orden = $cronograma->clases->count() * $clase->numero_semana + $cronograma->numero_sesion;
                    $clase->horas = $cronograma->numero_horas;
                    $curso->clases->push($clase);
                }
            }
            $curso->clases = $curso->clases->sortBy('orden');
            $curso->clases = $curso->clases->groupBy('numero_semana');
            $clases_flat = $curso->clases->flatten();
            $asistencias = [];
            foreach ($clases_flat as $clase_flat){
                if(!$clase_flat->asistencias->isEmpty()){
                    $asistencias = $clase_flat->asistencias->pluck('alumno');
                }
            }
            $curso->alumnos = Alumno::whereIn('alumno', $asistencias)->orderBy('NombreCompleto')->get();

        }

       return view('asistencia.alumno.clase.show', compact('alumno', 'semestre', 'cursos'));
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
