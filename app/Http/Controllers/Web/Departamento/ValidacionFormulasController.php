<?php

namespace App\Http\Controllers\Web\Departamento;

use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Formula;
use App\Http\Requests\DepartamentoRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Semestre;
use App\Silabo;
use App\Trabajador;

class ValidacionFormulasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;

        $trabajadores = $departamento->trabajadores->lists('Trabajador');
        $docentes = CursoProgramado::select('TrabajadorTeoria')->whereIn('TrabajadorTeoria', $trabajadores)
            ->where('semestre', $semestre)->distinct()->lists('TrabajadorTeoria');
        $docentes = Trabajador::select('Trabajador', 'NombreCompleto', 'Nombre', 'ApellidoPaterno', 'ApellidoMaterno', 'Direccion')->whereIn('Trabajador', $docentes)->get();
        $docentes->map(function ($docente) use ($semestre) {
            $docente->NombreCompleto = utf8_encode($docente->NombreCompleto);
            $docente->Nombre = utf8_encode($docente->Nombre);
            $docente->ApellidoPaterno = utf8_encode($docente->ApellidoPaterno);
            $docente->ApellidoMaterno = utf8_encode($docente->ApellidoMaterno);
            $docente->Direccion = utf8_encode($docente->Direccion);
            $docente->cursos = $docente->cursoprogramado($semestre)->get();
            $docente->cursos->map(function ($curso) {
                $curso->datos = $curso->datoscurso;
                $curso->datos->Nombre = $curso->datoscurso->Nombre;
                $curso->datos->Mascara = utf8_encode($curso->datoscurso->Mascara);
                $curso->Nombre = utf8_encode($curso->Nombre);
                $curso->datos->nombre_equipo_especializado = utf8_encode($curso->datoscurso->nombre_equipo_especializado);
                $curso->revisado = $curso->checkIfFormulaRevisada();
                $curso->completado = $curso->checkIfFormulaCorrecta();
                $curso->silabo = Silabo::where([
                    'escuela_id' => $curso->Escuela,
                    'curricula' => $curso->Curricula,
                    'curso' => trim($curso->Curso),
                    'seccion' => $curso->Seccion,
                    'semestre' => config('settings')->semestre
                ])->first();
                $curso->formula = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', '0')->get();
                return $curso;
            });
            return $docente;
        });

        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();

        return view('app.departamento.revision_formula.index', compact('departamentos', 'departamento', 'docentes', 'semestre', 'semestres'));
        //  return view('pages.director_departamento.formula.index', compact('departamentos', 'departamentoacademico', 'docentes'));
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
