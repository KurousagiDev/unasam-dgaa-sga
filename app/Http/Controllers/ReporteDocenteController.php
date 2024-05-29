<?php

namespace App\Http\Controllers;

use DB;
use PDF;
use App\Curso;
use App\Accion;
use App\Efecto;
use App\Formula;
use App\NotaAudit;
use App\Preguntao;
use App\Trabajador;
use App\Http\Requests;
use Illuminate\Http\Request;

use App\Traits\AsignaVariables;
use App\Models\Maestros\Semestre;
use App\Models\Audit\IngresoHorario;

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

        if (guard() == 'docente') {

        }
        $cabecera = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetCabecera ?,?", array($trabajador->Trabajador, $semestre->Semestre));
        $horarios = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($trabajador->Trabajador, $semestre->Semestre));

        //    return View('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'));


        return PDF::loadView('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'))->stream('Horario - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }

    public function carga(Trabajador $trabajador, Semestre $semestre)
    {
        if (!config('settings.ver_cargas')) {
            abort(403,'Suspendido temporalmente.');
        }
        //$carga = DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico, $semestre->Semestre, 'C', $trabajador->Trabajador, 'N'));
       $cargas =  collect(DB::connection('sqlsrv')->select('kw_reporte_carga_siga ?,?,?,?,?,?,?', array(
            '01', $trabajador->DepartamentoAcademico,
            $semestre->Semestre, 'C', $trabajador->Trabajador, 'NO', 4
       )))->groupBy('codigo_agrupacion');
       $cabecera = collect(DB::connection('sqlsrv')->select("kw_departamento_horario_cabecera ?,?", array($trabajador->Trabajador, $semestre->Semestre)));

       $cargas_codificadas = collect();
       $cargas->each(function ($carga, $key) use ($cabecera, $cargas_codificadas) {
           $color = $cabecera->whereLoose('codigo_agrupacion', $key)->first();
           $cargas_codificadas->push((object)[
               'cursos' => $carga,
               'color' => $color ? $color->color : '0',
               'codigo_color' => $color ? $color->codigo : '#FFFFFF'
           ]);
       });

       $cargas = $cargas_codificadas;
        return PDF::loadView('pages.trabajador.carga.show', compact('trabajador', 'cargas', 'semestre'))->stream('Carga académica - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');

    }

    public function cargaAll(Trabajador $trabajador)
    {
        if (!config('settings.ver_cargas')) {
            abort(403,'Suspendido temporalmente.');
        }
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
            $semestre->Semestre,
            '01',
            '20',
            '',
            '',
            '',
            $trabajador->Trabajador,
            '',
            '',
            '',
            '',
            'A',
            'Y'
        ]);
        array_map(function ($curso) {
            $curso->nombredocente = encode($curso->nombredocente);
            $curso->nombrecurso = encode($curso->nombrecurso);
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
            $curso->semestre,
            $curso->sede,
            $curso->escuela,
            $curso->curricula,
            $curso->curso,
            $curso->seccion,
            $trabajador->Trabajador,
            '',
            '',
            '',
            '',
            'F',
            'C'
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
            $semestre->Semestre,
            '01',
            '20',
            '',
            '',
            '',
            $trabajador->Trabajador,
            '',
            '',
            '',
            '',
            'A',
            'Y'
        ]);
        array_map(function ($curso) {
            $curso->nombrecurso = encode($curso->nombrecurso);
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

    /** Reporte de cumplimiento */

    public function cumplimiento(Trabajador $trabajador)
    {
        $semestre = $this->inicializarSemestre();

        $cursos = DB::connection('sqlsrv')->select('sga.kw_trabajador_cumplimiento ?,?', [
            $semestre,
            $trabajador->Trabajador
        ]);

        $cursos = $this->convierteConsultaAObjeto($cursos);

        $legajo = $trabajador->docentes()->where('semestre', $semestre)->first();

        $cargas = $cursos->pluck('curso_programado_id')->toArray();

        $trabajador->formulas = Formula::distinct('curso_programado_id')->whereIn('curso_programado_id', $cargas)->where('variable_id', '0')->get();
        $trabajador->notas = Formula::distinct('curso_programado_id')->whereIn('curso_programado_id', $cargas)->where('modificado', 1)->get();

        $cursos->map(function ($c) use ($trabajador) {
            $c->formulas = $trabajador->formulas->whereLoose('curso_programado_id', $c->curso_programado_id);
            $notas = NotaAudit::select('sga.notas.*', 'Alumno.NombreCompleto as nombre_completo', DB::raw('DENSE_RANK() OVER (PARTITION BY sga.notas.batch ORDER BY Alumno.NombreCompleto) AS rn'))
                ->join('Alumno', 'Alumno.Alumno', '=', 'sga.notas.alumno_id')
                ->where('curso_programado_id', $c->curso_programado_id)->withTrashed()
                ->orderBy('nombre_completo')->get();

            $batches = $notas->pluck('created_at', 'batch')->sort();
            $notas_agrupadas = $notas->groupBy('batch');
            foreach ($notas_agrupadas as $batch => $n) {
                $usuarios = DB::connection('sqlsrv')->table('sga.usuarios_todos')->select(DB::raw("CONCAT(id, ': ', nombre, ' - ', tipo) as nombre"))->whereIn('id', $n->pluck('usuario_id')->unique()->toArray())->get();
                $usuarios = collect($usuarios)->pluck('nombre')->implode('nombre');
                $new_notas[$batch] = [
                    'batch' => $batch,
                    'fecha_min' => $n->min('created_at'),
                    'fecha_max' => $n->max('created_at'),
                    'usuarios' => $usuarios,
                    'estacion' => $n->first()->database_user,
                    'variables' => $n->sortBy('id')->pluck('variable', 'formula_id')->unique(),
                    'datos' => $n->groupBy('alumno_id')->map(function ($n) {
                        $new_array = [
                            'n' => $n->first()->rn,
                            'codigo' => $n->first()->alumno_id,
                            'nombre_completo' => $n->first()->nombre_completo,
                        ];
                        foreach ($n as $nota) {
                            $new_array[$nota->variable] = round($nota->valor, 2);
                        }
                        return collect($new_array);
                    })
                ];
            }
            $c->notas = $new_notas;

            return $c;
        });

        return PDF::loadView('app.trabajador.reportes.cumplimiento', compact('cursos', 'semestre', 'trabajador', 'legajo'))
            ->stream('Reporte de cumplimiento - ' . $semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }
}
