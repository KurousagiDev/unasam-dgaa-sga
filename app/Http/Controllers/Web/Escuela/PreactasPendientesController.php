<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Acta;
use App\ActaValidacionAutorizacion;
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

        $cursoIdsPendientes = $cursos->pluck('CursoProgramado')->unique()->values();
        $actasPorCurso = $this->actasPreferidasPorCurso($semestre, $cursoIdsPendientes);
        $autorizacionesPorCurso = $this->autorizacionesPorCurso($semestre, $cursoIdsPendientes);
        $trabajadorIds = $cursos->pluck('TrabajadorTeoria')->filter()->unique()->values();
        $docentes = $this->docentesPorIds($trabajadorIds);

        $filas = [];
        foreach ($cursos as $curso) {
            $docente = $docentes->whereLoose('Trabajador', $curso->TrabajadorTeoria)->first();
            $acta = isset($actasPorCurso[$curso->CursoProgramado]) ? $actasPorCurso[$curso->CursoProgramado] : null;
            $autorizacion = isset($autorizacionesPorCurso[$curso->CursoProgramado])
                ? $autorizacionesPorCurso[$curso->CursoProgramado]
                : null;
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
                'autorizada' => (bool) $autorizacion,
                'autorizacion' => $autorizacion ? [
                    'justificacion' => $autorizacion->justificacion,
                    'created_at' => $autorizacion->created_at
                        ? $autorizacion->created_at->format('d/m/Y H:i')
                        : null,
                ] : null,
            ];
        }

        return view('app.escuela.preactas_pendientes.index', compact(
            'escuela', 'escuelas', 'semestre', 'semestres', 'filas', 'esAdmin'
        ));
    }

    /**
     * Autoriza al docente de teoría a validar la preacta de un curso.
     *
     * @param Escuela $escuela
     * @param int $cursoProgramado
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function autorizar(Escuela $escuela, $cursoProgramado, Request $request)
    {
        $this->restringirEscuela($escuela);
        $this->restringirAdministrador();

        $semestre = $this->semestreDesdeRequest($request);
        $this->validate($request, [
            'justificacion' => 'required|string|min:10',
            'semestre' => 'required|string',
        ]);

        $curso = $this->cursoDeEscuela($escuela, $cursoProgramado, $semestre);
        if ($this->actaAprobada($curso->CursoProgramado, $semestre)) {
            return response([
                'message' => 'La preacta de este curso ya está validada.',
            ], 422);
        }

        if (ActaValidacionAutorizacion::activa($curso->CursoProgramado, $semestre)) {
            return response([
                'message' => 'Este curso ya tiene una autorización vigente.',
            ], 422);
        }

        $autorizacion = ActaValidacionAutorizacion::create([
            'escuela_id' => $escuela->id,
            'curso_programado_id' => $curso->CursoProgramado,
            'semestre' => $semestre,
            'user_id' => user()->id,
            'justificacion' => $request->get('justificacion'),
        ]);

        return response([
            'message' => 'Se autorizó la validación de la preacta. El docente puede validarla aunque el periodo esté cerrado.',
            'autorizada' => true,
            'autorizacion' => [
                'justificacion' => $autorizacion->justificacion,
                'created_at' => $autorizacion->created_at
                    ? $autorizacion->created_at->format('d/m/Y H:i')
                    : null,
            ],
        ], 200);
    }

    /**
     * Revoca la autorización de validación de un curso.
     *
     * @param Escuela $escuela
     * @param int $cursoProgramado
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function revocar(Escuela $escuela, $cursoProgramado, Request $request)
    {
        $this->restringirEscuela($escuela);
        $this->restringirAdministrador();

        $semestre = $this->semestreDesdeRequest($request);
        $curso = $this->cursoDeEscuela($escuela, $cursoProgramado, $semestre);
        $autorizacion = ActaValidacionAutorizacion::activa($curso->CursoProgramado, $semestre);

        if (!$autorizacion) {
            return response([
                'message' => 'Este curso no tiene una autorización vigente.',
            ], 422);
        }

        $autorizacion->delete();

        return response([
            'message' => 'Se revocó la autorización de validación de la preacta.',
            'autorizada' => false,
            'autorizacion' => null,
        ], 200);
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
     * @param Escuela $escuela
     * @return void
     */
    private function restringirEscuela(Escuela $escuela)
    {
        if (!user() || !user()->escuelas->contains('id', $escuela->id)) {
            abort(403, 'No puede acceder a esta escuela');
        }
    }

    /**
     * @return void
     */
    private function restringirAdministrador()
    {
        if (!user() || !user()->administrador()) {
            abort(403, 'Solo un administrador puede autorizar la validación de preactas');
        }
    }

    /**
     * @param Escuela $escuela
     * @param int $cursoProgramado
     * @param string $semestre
     * @return CursoProgramado
     */
    private function cursoDeEscuela(Escuela $escuela, $cursoProgramado, $semestre)
    {
        return CursoProgramado::where('CursoProgramado', $cursoProgramado)
            ->where('Escuela', $escuela->escuela_id)
            ->where('Semestre', $semestre)
            ->firstOrFail();
    }

    /**
     * @param int $cursoProgramadoId
     * @param string $semestre
     * @return bool
     */
    private function actaAprobada($cursoProgramadoId, $semestre)
    {
        return Acta::where('curso_programado_id', $cursoProgramadoId)
            ->where('semestre', $semestre)
            ->where('aprobado', 1)
            ->exists();
    }

    /**
     * @param string $semestre
     * @param \Illuminate\Support\Collection $cursoIds
     * @return array
     */
    private function autorizacionesPorCurso($semestre, $cursoIds)
    {
        $mapa = [];
        if ($cursoIds->isEmpty()) {
            return $mapa;
        }

        foreach ($cursoIds->chunk(1000) as $chunk) {
            $autorizaciones = ActaValidacionAutorizacion::where('semestre', $semestre)
                ->whereIn('curso_programado_id', $chunk->values()->all())
                ->orderBy('id')
                ->get();

            foreach ($autorizaciones as $autorizacion) {
                $mapa[$autorizacion->curso_programado_id] = $autorizacion;
            }
        }

        return $mapa;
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
