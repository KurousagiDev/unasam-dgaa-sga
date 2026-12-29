<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Acta;
use App\CursoProgramado;
use App\Escuela;
use App\Http\Controllers\Controller;
use App\Semestre;
use App\Trabajador;
use Illuminate\Http\Request;

class PreactasPendientesController extends Controller
{
    /**
     * Detalle de preactas no validadas de una escuela.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        if (!user() || !user()->escuelas->contains('id', $escuela->id)) {
            abort(403, 'No puede acceder a esta escuela');
        }

        $semestre = $this->semestreDesdeRequest($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $esAdmin = user()->administrador();

        $cursos = CursoProgramado::programados($semestre)
            ->where('CursoProgramado.Escuela', $escuela->escuela_id)
            ->get();

        $cursoIds = $cursos->pluck('CursoProgramado')->unique()->values();
        $idsValidados = $this->idsCursosConRegistro(
            Acta::where('semestre', $semestre)->where('aprobado', 1),
            'curso_programado_id',
            $cursoIds
        );

        $cursos = $cursos->filter(function ($curso) use ($idsValidados) {
            return !isset($idsValidados[$curso->CursoProgramado]);
        })->values();

        $actasPorCurso = $this->actasPreferidasPorCurso($semestre, $cursos->pluck('CursoProgramado')->unique()->values());
        $trabajadorIds = $cursos->pluck('TrabajadorTeoria')->filter()->unique()->values();
        $docentes = $this->docentesPorIds($trabajadorIds);

        $filas = [];
        foreach ($cursos as $curso) {
            $docente = $docentes->whereLoose('Trabajador', $curso->TrabajadorTeoria)->first();
            $acta = isset($actasPorCurso[$curso->CursoProgramado]) ? $actasPorCurso[$curso->CursoProgramado] : null;
            $filas[] = [
                'CursoProgramado' => $curso->CursoProgramado,
                'curricula' => $curso->curricula,
                'curso' => $curso->curso,
                'ciclo' => $curso->ciclo,
                'Matriculado' => $curso->Matriculado,
                'tipo' => $curso->tipo,
                'nombre' => encode($curso->nombre),
                'TrabajadorTeoria' => $curso->TrabajadorTeoria,
                'departamento_academico' => $docente ? ($docente->departamento ? $docente->departamento->nombre : '-') : '--',
                'docente' => encode($docente ? $docente->NombreCompleto : '--'),
                'acta' => $acta ? [
                    'codigo' => $acta->codigo,
                    'aprobado' => (bool) $acta->aprobado,
                ] : null,
            ];
        }

        return view('app.escuela.preactas_pendientes.index', compact(
            'escuela', 'escuelas', 'semestre', 'semestres', 'filas', 'esAdmin'
        ));
    }

    /**
     * @param Request $request
     * @return string
     */
    private function semestreDesdeRequest(Request $request)
    {
        $semestre = trim((string) $request->get('semestre', ''));

        return $semestre !== '' ? $semestre : config('settings.semestre');
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @param  string $columna
     * @param  \Illuminate\Support\Collection $cursoIds
     * @return array
     */
    private function idsCursosConRegistro($query, $columna, $cursoIds)
    {
        $mapa = [];
        if ($cursoIds->isEmpty()) {
            return $mapa;
        }

        foreach ($cursoIds->chunk(1000) as $chunk) {
            $ids = (clone $query)
                ->whereIn($columna, $chunk->values()->all())
                ->distinct()
                ->pluck($columna);
            foreach ($ids as $id) {
                $mapa[$id] = true;
            }
        }

        return $mapa;
    }

    /**
     * @param  string $semestre
     * @param  \Illuminate\Support\Collection $cursoIds
     * @return array
     */
    private function actasPreferidasPorCurso($semestre, $cursoIds)
    {
        $actasPorCurso = [];
        if ($cursoIds->isEmpty()) {
            return $actasPorCurso;
        }

        foreach ($cursoIds->chunk(1000) as $chunk) {
            $actas = Acta::where('semestre', $semestre)
                ->whereIn('curso_programado_id', $chunk->values()->all())
                ->orderBy('id')
                ->get();

            foreach ($actas as $acta) {
                $actual = isset($actasPorCurso[$acta->curso_programado_id]) ? $actasPorCurso[$acta->curso_programado_id] : null;
                if (!$actual || $acta->aprobado || !$actual->aprobado) {
                    $actasPorCurso[$acta->curso_programado_id] = $acta;
                }
            }
        }

        return $actasPorCurso;
    }

    /**
     * @param  \Illuminate\Support\Collection $trabajadorIds
     * @return \Illuminate\Support\Collection
     */
    private function docentesPorIds($trabajadorIds)
    {
        if ($trabajadorIds->isEmpty()) {
            return collect([]);
        }

        $docentes = collect([]);
        foreach ($trabajadorIds->chunk(1000) as $chunk) {
            $lote = Trabajador::select('NombreCompleto', 'Trabajador', 'DepartamentoAcademico')
                ->whereIn('Trabajador', $chunk->values()->all())
                ->with('departamento')
                ->get();
            $docentes = $docentes->merge($lote);
        }

        return $docentes;
    }
}
