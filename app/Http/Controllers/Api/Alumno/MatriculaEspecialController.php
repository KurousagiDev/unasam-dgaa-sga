<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Alumno;
use App\Curso;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Http\Controllers\Controller;
use App\Http\Requests\MatriculaRequest;
use App\Rendimiento;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

class MatriculaEspecialController extends Controller
{
    use AsignaVariables;
    // TEMPORAL_MATRICULA_ESPECIAL: retirar este controlador cuando finalice el proceso.

    /**
     * Cursos permitidos para este proceso temporal.
     *
     * @var array
     */
    private $cursosPermitidosIds = [19784, 19785];

    public function create(Alumno $alumno, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'matricular', [$alumno, $semestre]);

        if (!$this->esAlumnoElegible($alumno, $semestre)) {
            return response(['message' => 'Alumno no elegible para matrícula especial'], 403);
        }

        $cursosPermitidos = $this->obtenerCursosPermitidos($alumno);
        $codigosCursosPermitidos = $cursosPermitidos->pluck('Curso')->map(function ($codigo) {
            return trim((string) $codigo);
        })->values();

        $cursosProgramados = CursoProgramado::query()
            ->with(['datoscurso.ciclo'])
            ->where('Semestre', $semestre)
            ->where('Escuela', $alumno->Escuela)
            ->where('Curricula', $alumno->Curricula)
            ->whereIn('Curso', $codigosCursosPermitidos)
            ->get()
            ->keyBy('Curso');

        $gruposProgramados = CursoProgramadoGrupo::query()
            ->where('Semestre', $semestre)
            ->where('Escuela', $alumno->Escuela)
            ->where('Curricula', $alumno->Curricula)
            ->whereIn('Curso', $codigosCursosPermitidos)
            ->get()
            ->groupBy('Curso');

        $cursos = $cursosPermitidos->map(function ($cursoPermitido) use ($alumno, $semestre, $cursosProgramados, $gruposProgramados) {
            $codigoCurso = (string) $cursoPermitido->Curso;
            $programado = $cursosProgramados->get($codigoCurso);
            $grupos = collect([]);

            if ($programado) {
                $grupos->push([
                    'seccion' => (string) $programado->Seccion,
                    'grupo' => '1',
                    'alumnos_teoria' => isset($programado->Matriculado) ? (int) $programado->Matriculado : 0,
                    'alumnos_practica' => isset($programado->Matriculado) ? (int) $programado->Matriculado : 0,
                    'docente' => isset($programado->Nombredocente) ? trim((string) $programado->Nombredocente) : '',
                ]);
            }

            foreach ($gruposProgramados->get($codigoCurso, collect([])) as $grupoProgramado) {
                $grupos->push([
                    'seccion' => (string) $grupoProgramado->Seccion,
                    'grupo' => (string) $grupoProgramado->Grupo,
                    'alumnos_teoria' => isset($grupoProgramado->Matriculado) ? (int) $grupoProgramado->Matriculado : 0,
                    'alumnos_practica' => isset($grupoProgramado->Matriculado) ? (int) $grupoProgramado->Matriculado : 0,
                    'docente' => $grupoProgramado->trabajador ? $grupoProgramado->trabajador->NombreCompleto : '',
                ]);
            }

            $grupos = $grupos
                ->unique(function ($item) {
                    return $item['seccion'] . '-' . $item['grupo'];
                })
                ->values();

            $rendimiento = Rendimiento::query()
                ->where('Alumno', $alumno->getId())
                ->where('Semestre', $semestre)
                ->where('Escuela', $alumno->Escuela)
                ->where('Curricula', $alumno->Curricula)
                ->where('Curso', $codigoCurso)
                ->where('TipoAprobado', 'M')
                ->first();

            $seccionSeleccionada = $rendimiento
                ? ((string) $rendimiento->Seccion . '-' . (string) $rendimiento->Grupo)
                : ($grupos->first() ? ($grupos->first()['seccion'] . '-' . $grupos->first()['grupo']) : '');

            return [
                'curso' => [
                    'codigo' => $codigoCurso,
                    'nombre' => $cursoPermitido->Nombre ?: ($programado && $programado->datoscurso ? $programado->datoscurso->Nombre : $codigoCurso),
                    'numero_creditos' => (int) $cursoPermitido->NumeroCreditos,
                    'tipo' => $cursoPermitido->TipoCurso,
                    'escuela_id' => (string) $alumno->Escuela,
                    'curricula' => (string) $alumno->Curricula,
                    'ciclo' => [
                        'romano' => $cursoPermitido->Ciclo,
                        'valor' => $cursoPermitido->ciclo
                            ? (int) $cursoPermitido->ciclo->Valor
                            : 0,
                    ],
                    'horas_teoria' => (int) $cursoPermitido->HorasTeoria,
                    'horas_practica' => (int) $cursoPermitido->HorasPractica,
                ],
                'veces' => $rendimiento ? max((int) $rendimiento->Vez - 1, 0) : 0,
                'llevable' => $grupos->count() > 0,
                'motivos' => $grupos->count() > 0 ? [] : ['No se aperturó este semestre.'],
                'grupos' => $grupos,
                'matriculado' => $rendimiento ? 1 : 0,
                'modificable' => $rendimiento ? (bool) $rendimiento->modificable : true,
                'rendimiento' => [
                    'id' => $rendimiento ? $rendimiento->Rendimiento : null,
                    'seccion' => $seccionSeleccionada,
                ],
            ];
        })->values();

        return [
            'cursos' => $cursos,
            'promedios' => $alumno->getCondicionAcademica($semestre),
        ];
    }

    public function store(Alumno $alumno, MatriculaRequest $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'matricular', [$alumno, $semestre]);

        if (!$this->esAlumnoElegible($alumno, $semestre)) {
            return response(['message' => 'Alumno no elegible para matrícula especial'], 403);
        }

        $curso = trim((string) $request->get('curso'));
        $cursosPermitidos = $this->obtenerCursosPermitidos($alumno);
        $codigosCursosPermitidos = $cursosPermitidos->pluck('Curso')->map(function ($codigo) {
            return trim((string) $codigo);
        })->values()->all();

        if (!in_array($curso, $codigosCursosPermitidos, true)) {
            return response(['message' => 'Curso no permitido para matrícula especial'], 403);
        }

        $seccionGrupo = (string) $request->get('seccion');
        $partes = explode('-', $seccionGrupo);
        if (count($partes) < 2 || empty($partes[0]) || empty($partes[1])) {
            return response(['message' => 'Sección y grupo inválidos'], 422);
        }
        $seccion = (string) $partes[0];
        $grupo = (string) $partes[1];

        if (!$this->seccionGrupoExiste($alumno, $semestre, $curso, $seccion, $grupo)) {
            return response(['message' => 'La sección/grupo seleccionada no existe para este curso'], 403);
        }

        $request->merge([
            'semestre' => config('settings.semestre'),
            'curso' => $curso,
            'escuela' => (string) $alumno->Escuela,
            'curricula' => (string) $alumno->Curricula,
            'seccion' => $seccion . '-' . $grupo,
        ]);

        return app(MatriculaController::class)->store($alumno, $request);
    }

    private function esAlumnoElegible(Alumno $alumno, $semestre)
    {
        // TEMPORAL_MATRICULA_ESPECIAL: reglas de elegibilidad temporal.
        return (string) $alumno->Escuela === '37'
            && (string) $alumno->Curricula === '01'
            && \Illuminate\Support\Str::startsWith((string) $alumno->alumno, '251.')
            && (string) $semestre === (string) config('settings.semestre');
    }

    private function obtenerCursosPermitidos(Alumno $alumno)
    {
        return Curso::query()
            ->with('ciclo')
            ->where('Escuela', $alumno->Escuela)
            ->where('Curricula', $alumno->Curricula)
            ->whereIn('id', $this->cursosPermitidosIds)
            ->orderBy('id')
            ->get();
    }

    private function seccionGrupoExiste(Alumno $alumno, $semestre, $curso, $seccion, $grupo)
    {
        $existeEnProgramadoGrupo = CursoProgramadoGrupo::query()
            ->where('Semestre', $semestre)
            ->where('Escuela', $alumno->Escuela)
            ->where('Curricula', $alumno->Curricula)
            ->where('Curso', $curso)
            ->where('Seccion', $seccion)
            ->where('Grupo', $grupo)
            ->exists();

        if ($existeEnProgramadoGrupo) {
            return true;
        }

        return $grupo === '1' && CursoProgramado::query()
            ->where('Semestre', $semestre)
            ->where('Escuela', $alumno->Escuela)
            ->where('Curricula', $alumno->Curricula)
            ->where('Curso', $curso)
            ->where('Seccion', $seccion)
            ->exists();
    }
}
