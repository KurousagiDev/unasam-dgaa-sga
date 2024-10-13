<?php

namespace Calidad\Http\Controllers;

use Calidad\Models\CriterioEscala;
use Calidad\Models\Curso;
use Calidad\Models\Escala;
use Calidad\Models\Escuela;
use Illuminate\Http\Request;
use DB;

class EvaluacionController extends Controller
{
    public function index()
    {
        $curso_id = 11558;
        $curso = Curso::with('resultados.criterios')->whereId($curso_id)->firstOrFail();

        $curso->resultados->map(function ($resultado) {
            $resultado->criterios->map(function ($criterio) {
                $criterios_escala = CriterioEscala::where('criterio_id', $criterio->id)->get();
                $criterio->valores = $criterios_escala;
                $criterio->valor = rand(2,5);
                return $criterio;
            });
            return $resultado;
        });

        $alumnos = DB::connection('sqlsrv')->select('EXEC calidad.kw_docente_curso_matriculados ?, ?', [
            '2020-2', $curso_id
        ]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);
        $escalas = Escala::get();

        return compact('curso', 'alumnos', 'escalas');
    }

    public function verificacion()
    {
        $curso_id = 11558;

        $curso = Curso::with('resultados.criterios')->where('id', $curso_id)->firstOrFail();
        
        $curso->resultados->map(function ($resultado) {
            $resultado->criterios->map(function ($criterio) {
                $criterios_escala = CriterioEscala::where('criterio_id', $criterio->id)->get();
                $criterio->valores = $criterios_escala;
                $criterio->valor = $criterios_escala->first()->escala_id;
                return $criterio;
            });
            return $resultado;
        });

        $alumnos = DB::connection('sqlsrv')->select('EXEC calidad.kw_docente_curso_matriculados ?, ?', [
            '2020-2', $curso_id
        ]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);
        $escalas = Escala::get();
        $curso->resultados->map(function($resultado) use ($alumnos){
            $notas = collect();
            foreach ($alumnos as $alumno) {
                foreach ($resultado->criterios as $criterio) {
                    $notas[$criterio->id . '-' . $alumno->id] = [
                        'criterio_id' => $criterio->id, 'alumno_id' => $alumno->id, 'escala_id' => $criterio->valor, 'valor' => 0, 'loading' => false
                    ];
                }
            }
            $resultado->notas = $notas;
            return $resultado;
        });

        return compact('curso', 'alumnos', 'escalas');
    }
}
