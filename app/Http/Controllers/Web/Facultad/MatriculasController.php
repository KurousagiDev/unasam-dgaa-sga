<?php

namespace App\Http\Controllers\Web\Facultad;

use App\Alumno;
use App\Boleta;
use App\Escuela;
use App\Models\Inteligencia\Matricula;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class MatriculasController extends Controller
{
    public function index($facultad, $semestre)
    {
        $matriculas = Matricula::where('semestre', $semestre);
        $total_m=$matriculas->count('alumno');
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        $escuelas = Escuela::where('facultad_id', $facultad)->where('activo','1')->get();
        $facultades = user()->facultades;
        $resultados = array();

        foreach ($escuelas as $esc) {
            array_push($resultados, ['escuela_id' => $esc->escuela_id,
                'escuela' => $esc->nombre,
                'cant_alumnos' => Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->count('alumno'),
                'cant_alumnos_m' => Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->where('sexo', 'M')->count('alumno'),
                'cant_alumnos_f' => Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->where('sexo', 'F')->count('alumno'),
                'num_matriculas' => Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->sum('cantidad'),
                'promedio_matriculas' => Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->avg('cantidad'),
                'debe_recaudar' => Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->sum('debe_pagar'),
                'promedio_creditos_matriculados' => ROUND(Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->avg('creditos_matriculados'), 2),
                'promedio_ponderado' => ROUND(Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->avg('promedio_ponderado'), 2),
                'promedio_semestre' => ROUND(Matricula::where('escuela', $esc->escuela_id)->where('semestre', $semestre)->avg('promedio_semestre'), 2)]);
        }
        $resultados = $this->convierteConsultaAObjeto($resultados);
        $total_alumnos = $resultados->sum('cant_alumnos');
        $total_alumnos_m = $resultados->sum('cant_alumnos_m');
        $total_alumnos_f = $resultados->sum('cant_alumnos_f');
        $total_matriculas = $resultados->sum('num_matriculas');
        $promedio_matriculas = $resultados->avg('promedio_matriculas');
        $total_a_recaudar = $resultados->sum('debe_recaudar');
        $promedio_general_cm = ROUND($resultados->avg('promedio_creditos_matriculados'), 2);
        $ponderado_general = ROUND($resultados->avg('promedio_ponderado'), 2);
        $ponderado_semestre = ROUND($resultados->avg('promedio_semestre'), 2);

        return view('app.facultad.matriculas.index', compact('facultad', 'facultades', 'semestres', 'resultados', 'total_alumnos',
            'total_alumnos_m', 'total_alumnos_f', 'total_matriculas', 'total_a_recaudar', 'promedio_general_cm', 'ponderado_general','promedio_matriculas',
            'ponderado_semestre'));
    }
}
