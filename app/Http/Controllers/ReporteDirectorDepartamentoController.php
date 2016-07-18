<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Formula;
use App\Trabajador;
use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;

class ReporteDirectorDepartamentoController extends Controller
{
    public function formula(DepartamentoAcademico $departamentoacademico, Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $trabajadores = $departamentoacademico->trabajadores->lists('Trabajador');
        $docentes = CursoProgramado::select('TrabajadorTeoria')->whereIn('TrabajadorTeoria', $trabajadores)
            ->where('semestre', $semestre)->distinct()->lists('TrabajadorTeoria');
        $docentes = Trabajador::whereIn('Trabajador', $docentes)->get();
        $docentes->map(function ($docente) use ($semestre) {
            $docente->NombreCompleto = utf8_encode($docente->NombreCompleto);
            $docente->Nombre = utf8_encode($docente->Nombre);
            $docente->ApellidoPaterno = utf8_encode($docente->ApellidoPaterno);
            $docente->ApellidoMaterno = utf8_encode($docente->ApellidoMaterno);
            $docente->Direccion = utf8_encode($docente->Direccion);
            $docente->cursos = $docente->cursoprogramado($semestre)->get();
            $docente->cursos->map(function ($curso) {
                $curso->datos = $curso->datoscurso;
                $curso->datoscurso->Nombre = utf8_encode($curso->datoscurso->Nombre);
                // $curso->Nombre = utf8_encode($curso->Nombre);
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
        $departamentos = DepartamentoAcademico::all();
//dd($docentes->first());
        // dd($docentes->take(6)->toJson());
        //  $docentes = '';
        $docentes = $docentes->take(12);
        return view('pages.director_departamento.formula.index', compact('departamentos', 'departamentoacademico', 'docentes'));
    }
}
