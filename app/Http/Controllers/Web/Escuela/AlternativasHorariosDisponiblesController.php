<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Curso;
use App\Escuela;
use App\Http\Controllers\Controller;
use App\Models\Maestros\Semestre;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlternativasHorariosDisponiblesController extends Controller
{
    /**
     * Muestra la vista principal del modulo.
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function index(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_cursos_virtuales', $escuela);

        $escuelas = user()->escuelas()->orderBy('nombre', 'asc')->get();
        $curriculaSeleccionada = $escuela->curriculas()->orderBy('Vigente', 'desc')->firstOrFail();
        $curricula = $this->asignarVariable('curricula', $curriculaSeleccionada->Curricula, $request);
        $curriculas = $escuela->curriculas()->orderBy('Vigente', 'desc')->orderBy('Curricula')->get();

        $semestreInicial = $this->inicializarSemestreAdelantado();
        $semestre = $this->asignarVariable('semestre', $semestreInicial, $request);
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'desc')->get();

        return view('app.escuela.alternativas_horarios_disponibles.index', compact(
            'escuela',
            'escuelas',
            'curricula',
            'curriculas',
            'semestre',
            'semestres'
        ));
    }

    /**
     * Muestra el horario de alternativas por curso en PDF.
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(Escuela $escuela, $curso, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_cursos_virtuales', $escuela);

        $semestre = $request->get('semestre', $this->inicializarSemestreAdelantado());
        $curricula = $request->get('curricula');

        if (!$curricula) {
            abort(422, 'Debe indicar la currícula.');
        }

        $cursoInfo = Curso::where('Escuela', $escuela->id)
            ->where('Curricula', $curricula)
            ->where('Curso', $curso)
            ->select('Curso', 'Codigo', 'Nombre', 'Curricula')
            ->first();

        if (!$cursoInfo) {
            abort(404, 'No se encontró el curso para la escuela/currícula seleccionada.');
        }

        $registros = collect(DB::connection('sqlsrv')->select(
            'EXEC sga.usako_reportes_encontrar_alternativas_horarios_por_curso ?,?,?,?',
            [$semestre, $escuela->id, $curricula, $curso]
        ))->map(function ($item) {
            $item->id = (int)($item->id ?? $item->Id ?? 0);
            $item->dia = strtoupper(trim($item->Dia ?? $item->dia ?? ''));
            $item->inicio = trim($item->inicio ?? '');
            $item->fin = trim($item->fin ?? '');
            $item->alumnos = (string)($item->alumnos ?? '');
            return $item;
        });

        $dias = ['LU', 'MA', 'MI', 'JU', 'VI', 'SA'];

        $bloques = $registros
            ->where('dia', 'LU')
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'inicio' => $item->inicio,
                    'fin' => $item->fin,
                    'sort' => strtotime($item->inicio) ?: 0,
                ];
            });

        // Si el procedimiento no devuelve LU, usar todos los bloques como respaldo.
        if ($bloques->isEmpty()) {
            $bloques = $registros->map(function ($item) {
                return [
                    'id' => $item->id,
                    'inicio' => $item->inicio,
                    'fin' => $item->fin,
                    'sort' => strtotime($item->inicio) ?: 0,
                ];
            });
        }

        $bloques = $bloques
            ->unique(function ($item) {
                return $item['inicio'] . '|' . $item['fin'];
            })
            ->sortBy('sort')
            ->values();

        $tabla = $bloques->map(function ($bloque) use ($dias, $registros) {
            $fila = [
                'id' => $bloque['id'],
                'inicio' => $bloque['inicio'],
                'fin' => $bloque['fin'],
                'dias' => [],
            ];

            foreach ($dias as $dia) {
                $registro = $registros->first(function ($index, $item) use ($dia, $bloque) {
                    return $item->dia === $dia
                        && $item->inicio === $bloque['inicio']
                        && $item->fin === $bloque['fin'];
                });

                $fila['dias'][$dia] = $registro ? $registro->alumnos : '';
            }

            return $fila;
        });

        return PDF::loadView('app.escuela.alternativas_horarios_disponibles.print', compact(
            'escuela',
            'cursoInfo',
            'semestre',
            'curricula',
            'dias',
            'tabla'
        ))->setPaper('A4', 'landscape')
            ->stream('Alternativas de horario - ' . $cursoInfo->Curso . ' - ' . $semestre . '.pdf');
    }
}
