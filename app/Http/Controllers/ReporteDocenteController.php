<?php

namespace App\Http\Controllers;

use App\Accion;
use App\Curso;
use App\Efecto;
use App\Models\Audit\IngresoHorario;
use App\Models\Maestros\Semestre;
use App\Preguntao;
use App\Trabajador;
use App\Traits\AsignaVariables;
use PDF;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;

class ReporteDocenteController extends Controller
{
    use AsignaVariables;

    public function horario(Trabajador $trabajador, Semestre $semestre)
    {

        IngresoHorario::create([
            'perfil_id' => $trabajador->getId(),
            'perfil_type' => get_class($trabajador),
            'ingresante_id' => user()->getId(),
            'ingresante_type' => get_class(user()),
            'correcto' => 1
        ]);

        if(guard()=='docente'){

        }
        $cabecera = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetCabecera ?,?", array($trabajador->Trabajador, $semestre->Semestre));
        $horarios = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($trabajador->Trabajador, $semestre->Semestre));

    //    return View('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'));


        return PDF::loadView('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'))->stream('Horario - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }

    public function carga(Trabajador $trabajador, Semestre $semestre)
    {
        if(guard()=='docente'){
           // abort(403,'La carga está siendo asignada');
        }
        $carga = DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico, $semestre->Semestre, 'C', $trabajador->Trabajador, 'N'));
        return PDF::loadView('pages.trabajador.carga.show', compact('trabajador', 'carga', 'semestre'))->stream('Carga académica - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');

    }

    public function cargaAll(Trabajador $trabajador)
    {
        $semestres = Semestre::where('Semestre', '>=', '2005-1')->get();
        foreach ($semestres as $semestre) {
            $semestre->carga = DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico, $semestre->Semestre, 'C', $trabajador->Trabajador, 'N'));
        }
        return PDF::loadView('pages.trabajador.carga.show_all', compact('trabajador', 'semestres'))->stream('Carga académica desde 2005-1 - ' . $trabajador->NombreCompleto . '.pdf');

    }

    public function reportes(Trabajador $trabajador)
    {
        return view('pages.trabajador.reportes_index', compact('trabajador'));
    }

    public function encuestaIndex(Trabajador $trabajador, Semestre $semestre)
    {
        $cursos = DB::connection('sqlsrv')->select('spIT_CAEncuestaReporte ?,?,?,?,?,?,?,?,?,?,?,?,?', [
            $semestre->Semestre, '01', '20', '', '', '', $trabajador->Trabajador, '', '', '', '', 'A', 'Y'
        ]);
        array_map(function ($curso) {
            $curso->nombredocente = utf8_encode($curso->nombredocente);
            $curso->nombrecurso = utf8_encode($curso->nombrecurso);
            $curso->ponderacion = $curso->totalalumnosencuesta * $curso->promedio;
            return $curso;
        }, $cursos);
        $cursos = collect($cursos);

        $resultado = 0;
        if ($cursos->sum('totalalumnosencuesta') > 0) {
            $resultado = round($cursos->sum('ponderacion') / $cursos->sum('totalalumnosencuesta'), 2);
        }
        switch ($resultado) {
            case $resultado >= 0 && $resultado < 25:
                $calificacion = 'Muy malo';
                break;
            case $resultado >= 25 && $resultado < 50:
                $calificacion = 'Malo';
                break;
            case $resultado >= 50 && $resultado < 65:
                $calificacion = 'Regular';
                break;
            case $resultado >= 65 && $resultado < 80:
                $calificacion = 'Bueno';
                break;
            case $resultado >= 80 && $resultado < 90:
                $calificacion = 'Muy bueno';
                break;
            case $resultado >= 90 && $resultado < 101:
                $calificacion = 'Sobresaliente';
                break;
            default:
                $calificacion = 'No calculado';
                break;
        }

        foreach ($cursos as $curso) {
            $curso->objetividad = $this->analisis($curso->escuela, $curso->curricula, $curso->curso, $curso->seccion);
        }

        return view('pages.trabajador.encuesta.index', compact('cursos', 'semestre', 'trabajador', 'calificacion'));
    }

    public function encuestaShow(Trabajador $trabajador, Request $request)
    {
        $curso = json_decode($request->get('curso'));

        $resultados = DB::connection('sqlsrv')->select('spIT_CAEncuestaReporte ?,?,?,?,?,?,?,?,?,?,?,?,?', [
            $curso->semestre, $curso->sede, $curso->escuela, $curso->curricula, $curso->curso, $curso->seccion,
            $trabajador->Trabajador, '', '', '', '', 'F', 'C'
        ]);

        $datos_curso = Curso::where('Curso', $curso->curso)->where('Curricula', $curso->curricula)->where('Escuela', $curso->escuela)->firstOrFail();

        if ($request->has('pdf')) {
            return PDF::loadView('app.trabajador.encuesta.print', compact('resultados', 'curso', 'trabajador', 'datos_curso'))
                ->stream('Resultados encuesta - ' . $curso->semestre . ' - ' . $datos_curso->Nombre . '.pdf');
        }
        return view('app.trabajador.encuesta.show', compact('resultados', 'curso', 'trabajador', 'datos_curso'));
    }

    public function encuestaPrint(Trabajador $trabajador, Semestre $semestre)
    {
        $cursos = DB::connection('sqlsrv')->select('spIT_CAEncuestaReporte ?,?,?,?,?,?,?,?,?,?,?,?,?', [
            $semestre->Semestre, '01', '20', '', '', '', $trabajador->Trabajador, '', '', '', '', 'A', 'Y'
        ]);
        array_map(function ($curso) {
            $curso->nombrecurso = utf8_encode($curso->nombrecurso);
            $curso->ponderacion = $curso->totalalumnosencuesta * $curso->promedio;
            return $curso;
        }, $cursos);
        $cursos = collect($cursos);
        $resultado = 0;
        if ($cursos->sum('totalalumnosencuesta') > 0) {
            $resultado = round($cursos->sum('ponderacion') / $cursos->sum('totalalumnosencuesta'), 2);
        }

        switch ($resultado) {
            case $resultado >= 0 && $resultado < 25:
                $calificacion = 'Muy malo';
                break;
            case $resultado >= 25 && $resultado < 50:
                $calificacion = 'Malo';
                break;
            case $resultado >= 50 && $resultado < 65:
                $calificacion = 'Regular';
                break;
            case $resultado >= 65 && $resultado < 80:
                $calificacion = 'Bueno';
                break;
            case $resultado >= 80 && $resultado < 90:
                $calificacion = 'Muy bueno';
                break;
            case $resultado >= 90 && $resultado < 101:
                $calificacion = 'Sobresaliente';
                break;
            default:
                $calificacion = 'No calculado';
                break;
        }

        return PDF::loadView('app.trabajador.encuesta.index_print', compact('cursos', 'semestre', 'trabajador', 'calificacion'))
            ->stream('Resultados encuesta - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }


    private function analisis($esccuela1, $curricula1, $curso1, $seccion1)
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

        if ($a[1][0] <= 0) {
            $mensaje = 'No hay respuesta';
        } else {
            $mensaje = $this->interpretacion($a, $m, $x, $y);
        }
        return $mensaje;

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
