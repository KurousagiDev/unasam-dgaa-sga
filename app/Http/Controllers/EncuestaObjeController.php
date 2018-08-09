<?php

namespace App\Http\Controllers;

use App\Semestre;
use App\verPregunta;
use App\Preguntao;
use App\Accion;
use App\Efecto;
use Illuminate\Http\Request;
use App\Alumno;
use App\Http\Requests\EncuestaRequest;
use App\Rendimiento;
use Illuminate\Support\Facades\DB;
use App\Http\Requests;

use App\Traits\AsignaVariables;

class EncuestaObjeController extends Controller
{
    use AsignaVariables;


    public function index(Alumno $alumno, EncuestaRequest $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        Semestre::findOrFail($semestre);
        $cursos = $alumno->rendimientos($semestre)->get()->load('curso');

        return view('pages.alumno.mostrarencuesta.index', compact('alumno', 'semestre', 'cursos'));
    }


    public function create(Alumno $alumno, EncuestaRequest $request)
    {
        $rendimiento = Rendimiento::findOrFail($request->get('curso'));

        $preguntas = verPregunta::get();
        $preguntas->map(function ($pregunta) {
            return $pregunta->PREGUNTA = utf8_encode($pregunta->PREGUNTA);
        });
        $preguntas = json_encode($preguntas->toArray());

        return view('Objetividad.MostrarPregunta', compact('alumno', 'rendimiento', 'preguntas'));
    }

    public function store(Alumno $alumno, EncuestaRequest $request)
    {
        $this->validate($request, [
            'preguntas.*.respuesta' => 'required|min:1|max:10|numeric'
        ]);

        $respuestas = $request->get('preguntas');
        $rendimiento = $request->get('curso');

        $respuestas = array_map(function ($respuesta) use ($rendimiento, $alumno) {
            $respuesta['Rendimiento'] = $rendimiento;
            $respuesta['idpreguntao'] = $respuesta['id'];
            $respuesta['idescala'] = $respuesta['respuesta'];
            array_forget($respuesta, ['PREGUNTA', 'id', 'respuesta']);
            return $respuesta;
        }, $respuestas);
        DB::connection('sqlsrv')->table('objetividad.respuestao')->insert($respuestas);

    }

    public function analisis($esccuela1, $curricula1, $curso1, $seccion1)
    {
        $preguntas = Preguntao::get();
        $escuela = $esccuela1;
        $curricula = $curricula1;
        $curso = $curso1;
        $seccion = $seccion1;

        //INCIDENCIA
        foreach ($preguntas as $pregunta) {
            //incidencia
            if ($pregunta->estado == 1) {
                $pregunta->incidencia = $this->incidencia($pregunta->id, $escuela, $curricula, $curso, $seccion);
            } else {
                $pregunta->incidencia = 1;
            }

            //LLENAR MATRICES 'M' 'A' 'B'
            if ($pregunta->tipo1 == 'A') {
                if ($pregunta->tipo2 == 'A') {
                    $b[$pregunta->id1 - 1][$pregunta->id2 - 1] = $pregunta->incidencia;
                } else {
                    $m[$pregunta->id1 - 1][$pregunta->id2 - 1] = $pregunta->incidencia;
                }
            } else {
                $a[$pregunta->id1 - 1][$pregunta->id2 - 1] = $pregunta->incidencia;
            }
        }

        //EFECTOS OLVIDADOS
        $z = $this->efectosOlvidados($m, $b);

        $z = $this->transponer($z);
        $a = $this->transponer($a);

        $m1 = $this->efectosOlvidados($z, $a);

        //$z = $this->transponer($z);
        //$a = $this->transponer($a);
        $m1 = $this->transponer($m1);

        $max = 0;

        for ($i = 0; $i < count($m); $i++) {
            for ($j = 0; $j < count($m[$i]); $j++) {
                $resta[$i][$j] = $m1[$i][$j] - $m[$i][$j];
                if ($max < $resta[$i][$j]) {
                    $max = $resta[$i][$j];
                    $x = $i;
                    $y = $j;
                }
            }
        }

        $mensaje = $this->interpretacion($a, $m, $x, $y);

        dd($mensaje);
    }

    private function incidencia($pregunta, $escuela, $curricula, $curso, $seccion)
    {
        $semestre = $this->inicializarSemestre(request());
        $serieNormalizada = collect(DB::connection('sqlsrv')->select('Exec [objetividad].[obj_serie_normalizada] ?,?,?,?,?,?', [$pregunta, $semestre, $escuela, $curricula, $curso, $seccion]));
        $totalFrecuencia = 1;
        $sumaAcumulacion = 0;

        foreach ($serieNormalizada as $item) {
            //$item->acumulacion = $totalFrecuencia;
            $sumaAcumulacion += $totalFrecuencia;
            $totalFrecuencia -= $item->normalizacion;
        }
        $sumaAcumulacion /= 10;
        return $sumaAcumulacion;
    }

    private function efectosOlvidados($primera, $segunda)
    {
        for ($i = 0; $i < count($primera); $i++) {
            for ($j = 0; $j < count($primera[$i]); $j++) {
                $mayor = 0;
                for ($k = 0; $k < count($primera); $k++) {

                    //Encontrar el menor del par
                    if ($primera[$k][$j] > $segunda[$i][$k]) {
                        $menor = $segunda[$i][$k];
                    } else {
                        $menor = $primera[$k][$j];
                    }

                    //Encontrar el mayor de los menores
                    if ($mayor < $menor) {
                        $mayor = $menor;
                    }

                }

                $respuesta[$i][$j] = $mayor;

            }
        }
        return $respuesta;
    }

    private function transponer($array)
    {
        return array_map(null, ...$array);
    }

    //$b = $acciones
    private function interpretacion($a, $m, $x, $y)
    {
        $accion = Accion::where('id', $x + 1)->first();
        $efecto = Efecto::where('id', $y + 1)->first();

        $y1 = array_search(max($m[$x]), $m[$x]);

        $efecto2 = Efecto::where('id', $y1 + 1)->first();

        $mensaje = $accion->accion . " incide sobre " . $efecto2->efecto . " a través de " . $efecto->efecto;

        return $mensaje;
    }
}
