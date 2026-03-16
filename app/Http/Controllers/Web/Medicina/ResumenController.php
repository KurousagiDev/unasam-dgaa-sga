<?php

namespace App\Http\Controllers\Web\Medicina;

use App\Http\Controllers\Controller;
use App\Curso;
use App\Trabajador;
use App\Traits\AsignaVariables;
use App\Models\Maestros\Ambiente;
use Illuminate\Http\Request;
use PDF;

class ResumenController extends Controller
{
    use AsignaVariables;

    /**
     * Resumen: selectores departamento y semestre, tabla de docentes del departamento.
     */
    public function index(Request $request)
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $departamento = $request->get('departamento') ?? (!$departamentos->isEmpty() ? $departamentos->first()->id : 0);
        $semestres = $this->listarSemestres();
        $semestre = $this->inicializarSemestre($request);

        $docentes = collect();
        if ($departamento) {
            $docentes = Trabajador::query()
                ->select([
                    'Trabajador.Trabajador',
                    'Trabajador.NombreCompleto',
                    'Trabajador.Condicion as condicion_codigo',
                    'Condicion.Descripcion as condicion',
                    'Dedicacion.Descripcion as dedicacion',
                    'Categoria.Descripcion as categoria',
                ])
                ->leftJoin('Condicion', 'Trabajador.Condicion', '=', 'Condicion.Condicion')
                ->leftJoin('Dedicacion', 'Trabajador.Dedicacion', '=', 'Dedicacion.Dedicacion')
                ->leftJoin('Categoria', 'Trabajador.Categoria', '=', 'Categoria.Categoria')
                ->where('Trabajador.DepartamentoAcademico', $departamento)
                ->orderBy('Trabajador.NombreCompleto')
                ->get();

            foreach ($docentes as $doc) {
                if ((string) $doc->condicion_codigo === '01') {
                    $semanas = rand(6, 12);
                    $total = $semanas * 16;
                } else {
                    $semanas = rand(14, 20);
                    $total = $semanas * 16;
                }
                $bloques = (int) ($total / 16);
                $bloques_teoria = $bloques > 0 ? rand(0, $bloques) : 0;
                $doc->horas_teoria = $bloques_teoria * 16;
                $doc->horas_practica = $total - $doc->horas_teoria;
                $doc->horas_totales = $total;
            }
        }

        return view('medicina.resumen.index', compact(
            'departamentos',
            'departamento',
            'semestres',
            'semestre',
            'docentes'
        ));
    }

    /**
     * Reporte por docente. Cabecera de carga con datos hardcodeados (cursos 19779, 19780).
     */
    public function reporte($trabajador)
    {
        $docente = Trabajador::with('departamento')->where('Trabajador', $trabajador)->first();
        if (!$docente) {
            abort(404, 'Docente no encontrado.');
        }
        $semestre = $this->inicializarSemestre(request());

        // Datos hardcodeados: cursos de la tabla Curso con id IN (19779, 19780)
        $numSemanas = 3; // horario de solo 3 semanas: todas las horas se multiplican por este valor
        $cursos = Curso::with('escuela')
            ->whereIn('id', [19779, 19780])
            ->orderBy('Curso')
            ->get();

        $totalHoras = 0;
        $cargas = $cursos->map(function ($curso, $index) use (&$totalHoras, $numSemanas) {
            $ht = isset($curso->HorasTeoria) ? (int) $curso->HorasTeoria : 0;
            $hp = isset($curso->HorasPractica) ? (int) $curso->HorasPractica : 0;
            $htTotal = $ht * $numSemanas;
            $hpTotal = $hp * $numSemanas;
            $totalHoras += $htTotal + $hpTotal;
            $escuelaNombre = $curso->escuela ? $curso->escuela->nombre : ($curso->Escuela ?? '—');
            $hr = isset($curso->HorasReales) ? (int) $curso->HorasReales : ($ht + $hp);
            $hrTotal = $hr * $numSemanas;
            return (object) [
                'numero' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'curso' => $curso->Curso,
                'nombre' => $curso->Nombre ?? '—',
                'ciclo' => $curso->Ciclo ?? '—',
                'escuelita' => $escuelaNombre,
                'numerocreditos' => $curso->NumeroCreditos ?? '—',
                'seccion' => 1,
                'grupo' => 1,
                'horasteoria' => $htTotal ?: '—',
                'horaspractica' => $hpTotal ?: '—',
                'horasreales' => (($hr - $ht) * $numSemanas) ?: '—',
                'total' => $hrTotal,
                'HorasTeoria' => $ht,
                'HorasPractica' => $hp,
            ];
        });

        // Colores por curso (como en app/alumno/horario/show)
        $coloresPaleta = ['#d4edda', '#cce5ff', '#fff3cd', '#f8d7da', '#e2d5f1'];
        $cursoColores = [];
        foreach ($cursos as $idx => $curso) {
            $cursoColores[$curso->Curso] = isset($coloresPaleta[$idx]) ? $coloresPaleta[$idx] : $coloresPaleta[0];
        }

        // Horario: una semana por tabla; bloques de 2+ horas consecutivas por día
        $bloqueHorasMin = 4; // mínimo de horas seguidas por bloque (2 o más)
        $ambientes = Ambiente::select('Ambiente')->orderBy('Ambiente')->get();
        $semanasHorario = collect(range(1, 16))->random(min(3, 16))->values()->sort()->values()->all();
        $diasNombres = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
        $horasRango = range(7, 21);
        $numDias = count($diasNombres);
        $horaMin = min($horasRango);
        $horaMax = max($horasRango);
        $horariosPorSemana = [];

        foreach ($semanasHorario as $numSemana) {
            // Construir bloques de 2h (o 1h si queda suelto)
            $bloques = [];
            foreach ($cursos as $idx => $curso) {
                $ht = isset($curso->HorasTeoria) ? (int) $curso->HorasTeoria : 0;
                $hp = isset($curso->HorasPractica) ? (int) $curso->HorasPractica : 0;
                $codigo = $curso->Curso;
                $nombre = $curso->Nombre ?? $codigo;
                $resto = $ht;
                while ($resto >= $bloqueHorasMin) {
                    $bloques[] = ['curso' => $codigo, 'nombre' => $nombre, 'tipo' => 'T', 'size' => $bloqueHorasMin];
                    $resto -= $bloqueHorasMin;
                }
                if ($resto > 0) {
                    $bloques[] = ['curso' => $codigo, 'nombre' => $nombre, 'tipo' => 'T', 'size' => $resto];
                }
                $resto = $hp;
                while ($resto >= $bloqueHorasMin) {
                    $bloques[] = ['curso' => $codigo, 'nombre' => $nombre, 'tipo' => 'P', 'size' => $bloqueHorasMin];
                    $resto -= $bloqueHorasMin;
                }
                if ($resto > 0) {
                    $bloques[] = ['curso' => $codigo, 'nombre' => $nombre, 'tipo' => 'P', 'size' => $resto];
                }
            }
            shuffle($bloques);

            $occupied = [];
            for ($d = 0; $d < $numDias; $d++) {
                for ($h = $horaMin; $h <= $horaMax; $h++) {
                    $occupied[$d][$h] = false;
                }
            }

            $horariosSemana = [];
            foreach ($bloques as $bloque) {
                $size = (int) $bloque['size'];
                $validPositions = [];
                for ($dia = 0; $dia < $numDias; $dia++) {
                    for ($hora = $horaMin; $hora <= $horaMax - $size + 1; $hora++) {
                        $libre = true;
                        for ($k = 0; $k < $size; $k++) {
                            if ($occupied[$dia][$hora + $k]) {
                                $libre = false;
                                break;
                            }
                        }
                        if ($libre) {
                            $validPositions[] = ['dia' => $dia, 'hora' => $hora];
                        }
                    }
                }
                if (empty($validPositions)) {
                    continue;
                }
                $pos = $validPositions[array_rand($validPositions)];
                $ambiente = !$ambientes->isEmpty() ? $ambientes->random()->Ambiente : '—';
                $color = isset($cursoColores[$bloque['curso']]) ? $cursoColores[$bloque['curso']] : '#f8f9fa';
                for ($k = 0; $k < $size; $k++) {
                    $h = $pos['hora'] + $k;
                    $occupied[$pos['dia']][$h] = true;
                    $horariosSemana[] = [
                        'dia' => $pos['dia'],
                        'hora' => $h,
                        'curso' => $bloque['curso'],
                        'nombre' => $bloque['nombre'],
                        'tipo' => $bloque['tipo'],
                        'ambiente' => $ambiente,
                        'color' => $color,
                    ];
                }
            }
            $horariosPorSemana[$numSemana] = $horariosSemana;
        }

        return view('medicina.resumen.reporte', compact(
            'docente',
            'semestre',
            'cargas',
            'totalHoras',
            'semanasHorario',
            'diasNombres',
            'horasRango',
            'horariosPorSemana',
            'cursoColores'
        ));
    }

    /**
     * Reporte por docente en PDF (mismos datos que reporte).
     */
    public function reportePdf($trabajador)
    {
        $docente = Trabajador::with('departamento')->where('Trabajador', $trabajador)->first();
        if (!$docente) {
            abort(404, 'Docente no encontrado.');
        }
        $semestre = $this->inicializarSemestre(request());

        $numSemanas = 3;
        $cursos = Curso::with('escuela')
            ->whereIn('id', [19779, 19780])
            ->orderBy('Curso')
            ->get();

        $totalHoras = 0;
        $cargas = $cursos->map(function ($curso, $index) use (&$totalHoras, $numSemanas) {
            $ht = isset($curso->HorasTeoria) ? (int) $curso->HorasTeoria : 0;
            $hp = isset($curso->HorasPractica) ? (int) $curso->HorasPractica : 0;
            $htTotal = $ht * $numSemanas;
            $hpTotal = $hp * $numSemanas;
            $totalHoras += $htTotal + $hpTotal;
            $escuelaNombre = $curso->escuela ? $curso->escuela->nombre : ($curso->Escuela ?? '—');
            $hr = isset($curso->HorasReales) ? (int) $curso->HorasReales : ($ht + $hp);
            $hrTotal = $hr * $numSemanas;
            return (object) [
                'numero' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'curso' => $curso->Curso,
                'nombre' => $curso->Nombre ?? '—',
                'ciclo' => $curso->Ciclo ?? '—',
                'escuelita' => $escuelaNombre,
                'numerocreditos' => $curso->NumeroCreditos ?? '—',
                'seccion' => 1,
                'grupo' => 1,
                'horasteoria' => $htTotal ?: '—',
                'horaspractica' => $hpTotal ?: '—',
                'horasreales' => (($hr - $ht) * $numSemanas) ?: '—',
                'total' => $hrTotal,
                'HorasTeoria' => $ht,
                'HorasPractica' => $hp,
            ];
        });

        $coloresPaleta = ['#d4edda', '#cce5ff', '#fff3cd', '#f8d7da', '#e2d5f1'];
        $cursoColores = [];
        foreach ($cursos as $idx => $curso) {
            $cursoColores[$curso->Curso] = isset($coloresPaleta[$idx]) ? $coloresPaleta[$idx] : $coloresPaleta[0];
        }

        // Horario: bloques de 2+ horas consecutivas (misma lógica que reporte)
        $bloqueHorasMin = 4;
        $ambientes = Ambiente::select('Ambiente')->orderBy('Ambiente')->get();
        $semanasHorario = collect(range(1, 16))->random(min(3, 16))->values()->sort()->values()->all();
        $diasNombres = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
        $horasRango = range(7, 21);
        $numDias = count($diasNombres);
        $horaMin = min($horasRango);
        $horaMax = max($horasRango);
        $horariosPorSemana = [];

        foreach ($semanasHorario as $numSemana) {
            $bloques = [];
            foreach ($cursos as $idx => $curso) {
                $ht = isset($curso->HorasTeoria) ? (int) $curso->HorasTeoria : 0;
                $hp = isset($curso->HorasPractica) ? (int) $curso->HorasPractica : 0;
                $codigo = $curso->Curso;
                $nombre = $curso->Nombre ?? $codigo;
                $resto = $ht;
                while ($resto >= $bloqueHorasMin) {
                    $bloques[] = ['curso' => $codigo, 'nombre' => $nombre, 'tipo' => 'T', 'size' => $bloqueHorasMin];
                    $resto -= $bloqueHorasMin;
                }
                if ($resto > 0) {
                    $bloques[] = ['curso' => $codigo, 'nombre' => $nombre, 'tipo' => 'T', 'size' => $resto];
                }
                $resto = $hp;
                while ($resto >= $bloqueHorasMin) {
                    $bloques[] = ['curso' => $codigo, 'nombre' => $nombre, 'tipo' => 'P', 'size' => $bloqueHorasMin];
                    $resto -= $bloqueHorasMin;
                }
                if ($resto > 0) {
                    $bloques[] = ['curso' => $codigo, 'nombre' => $nombre, 'tipo' => 'P', 'size' => $resto];
                }
            }
            shuffle($bloques);

            $occupied = [];
            for ($d = 0; $d < $numDias; $d++) {
                for ($h = $horaMin; $h <= $horaMax; $h++) {
                    $occupied[$d][$h] = false;
                }
            }

            $horariosSemana = [];
            foreach ($bloques as $bloque) {
                $size = (int) $bloque['size'];
                $validPositions = [];
                for ($dia = 0; $dia < $numDias; $dia++) {
                    for ($hora = $horaMin; $hora <= $horaMax - $size + 1; $hora++) {
                        $libre = true;
                        for ($k = 0; $k < $size; $k++) {
                            if ($occupied[$dia][$hora + $k]) {
                                $libre = false;
                                break;
                            }
                        }
                        if ($libre) {
                            $validPositions[] = ['dia' => $dia, 'hora' => $hora];
                        }
                    }
                }
                if (empty($validPositions)) {
                    continue;
                }
                $pos = $validPositions[array_rand($validPositions)];
                $ambiente = !$ambientes->isEmpty() ? $ambientes->random()->Ambiente : '—';
                $color = isset($cursoColores[$bloque['curso']]) ? $cursoColores[$bloque['curso']] : '#f8f9fa';
                for ($k = 0; $k < $size; $k++) {
                    $h = $pos['hora'] + $k;
                    $occupied[$pos['dia']][$h] = true;
                    $horariosSemana[] = [
                        'dia' => $pos['dia'],
                        'hora' => $h,
                        'curso' => $bloque['curso'],
                        'nombre' => $bloque['nombre'],
                        'tipo' => $bloque['tipo'],
                        'ambiente' => $ambiente,
                        'color' => $color,
                    ];
                }
            }
            $horariosPorSemana[$numSemana] = $horariosSemana;
        }

        $nombreArchivo = 'Reporte-docente-' . $docente->Trabajador . '-' . $semestre . '.pdf';

        return PDF::loadView('medicina.resumen.reporte_pdf', compact(
            'docente',
            'semestre',
            'cargas',
            'totalHoras',
            'semanasHorario',
            'diasNombres',
            'horasRango',
            'horariosPorSemana',
            'cursoColores'
        ))->setPaper('b4')->stream($nombreArchivo);
    }
}
