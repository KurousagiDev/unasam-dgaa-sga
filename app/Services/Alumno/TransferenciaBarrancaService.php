<?php

namespace App\Services\Alumno;

use Exception;
use Illuminate\Support\Facades\DB;

class TransferenciaBarrancaService
{
    private $columnCache = [];

    public function prevision($codigoAlumnoBarranca)
    {
        $alumnoBarranca = $this->obtenerAlumnoBarranca($codigoAlumnoBarranca);

        if (!$alumnoBarranca) {
            return [
                'encontrado_barranca' => false,
                'alumno_barranca' => null,
                'alumno_produccion_existe' => false,
                'resumen' => [
                    'curriculas_a_insertar' => 0,
                    'cursos_a_insertar' => 0,
                    'rendimientos_a_insertar' => 0,
                    'rendimientos_existentes' => 0,
                ],
                'detalles' => [],
            ];
        }

        $alumnoProduccion = $this->obtenerAlumnoProduccion($codigoAlumnoBarranca);
        $rendimientosBarranca = $this->obtenerRendimientosBarranca($codigoAlumnoBarranca);

        $resumen = [
            'curriculas_a_insertar' => 0,
            'cursos_a_insertar' => 0,
            'rendimientos_a_insertar' => 0,
            'rendimientos_existentes' => 0,
        ];

        $detalles = [];
        $curriculasPendientes = [];
        $cursosPendientes = [];

        foreach ($rendimientosBarranca as $rendimiento) {
            $curriculaClave = $rendimiento->Escuela . '|' . $rendimiento->Curricula;
            $cursoClave = $rendimiento->Escuela . '|' . $rendimiento->Curricula . '|' . $rendimiento->Curso;

            $requiereCurricula = !$this->existeCurriculaProduccion($rendimiento->Escuela, $rendimiento->Curricula);
            $requiereCurso = !$this->existeCursoProduccion($rendimiento->Escuela, $rendimiento->Curricula, $rendimiento->Curso);
            $existeRendimiento = $this->existeRendimientoProduccion($rendimiento, $codigoAlumnoBarranca);

            if ($requiereCurricula) {
                $curriculasPendientes[$curriculaClave] = true;
            }

            if ($requiereCurso) {
                $cursosPendientes[$cursoClave] = true;
            }

            if ($existeRendimiento) {
                $resumen['rendimientos_existentes']++;
            } else {
                $resumen['rendimientos_a_insertar']++;
            }

            $detalles[] = [
                'semestre' => $rendimiento->Semestre,
                'escuela' => $rendimiento->Escuela,
                'curricula' => $rendimiento->Curricula,
                'curso' => $rendimiento->Curso,
                'seccion' => $rendimiento->Seccion,
                'grupo' => $rendimiento->Grupo,
                'vez' => $rendimiento->Vez,
                'promedio' => $rendimiento->Promedio,
                'requiere_curricula' => $requiereCurricula,
                'requiere_curso' => $requiereCurso,
                'rendimiento_ya_existe' => $existeRendimiento,
            ];
        }

        $resumen['curriculas_a_insertar'] = count($curriculasPendientes);
        $resumen['cursos_a_insertar'] = count($cursosPendientes);

        return [
            'encontrado_barranca' => true,
            'alumno_barranca' => $alumnoBarranca,
            'alumno_produccion_existe' => (bool) $alumnoProduccion,
            'resumen' => $resumen,
            'detalles' => $detalles,
        ];
    }

    public function ejecutar($codigoAlumnoBarranca, $usuarioId = null)
    {
        $alumnoBarranca = $this->obtenerAlumnoBarranca($codigoAlumnoBarranca);

        if (!$alumnoBarranca) {
            throw new Exception('No se encontró el alumno en la base de datos de Barranca.');
        }

        return DB::connection('sqlsrv')->transaction(function () use ($codigoAlumnoBarranca, $alumnoBarranca, $usuarioId) {
            $estadisticas = [
                'alumno_insertado' => false,
                'curriculas_insertadas' => 0,
                'cursos_insertados' => 0,
                'rendimientos_insertados' => 0,
                'rendimientos_existentes' => 0,
            ];

            if (!$this->obtenerAlumnoProduccion($codigoAlumnoBarranca)) {
                $this->insertarAlumnoProduccion($alumnoBarranca);
                $estadisticas['alumno_insertado'] = true;
            }

            $rendimientosBarranca = $this->obtenerRendimientosBarranca($codigoAlumnoBarranca);

            foreach ($rendimientosBarranca as $rendimiento) {
                if ($this->insertarCurriculaSiFalta($rendimiento->Escuela, $rendimiento->Curricula)) {
                    $estadisticas['curriculas_insertadas']++;
                }

                if ($this->insertarCursoSiFalta($rendimiento->Escuela, $rendimiento->Curricula, $rendimiento->Curso)) {
                    $estadisticas['cursos_insertados']++;
                }

                if ($this->existeRendimientoProduccion($rendimiento, $codigoAlumnoBarranca)) {
                    $estadisticas['rendimientos_existentes']++;
                    continue;
                }

                $this->insertarRendimientoProduccion($rendimiento, $codigoAlumnoBarranca, $usuarioId);
                $estadisticas['rendimientos_insertados']++;
            }

            return $estadisticas;
        });
    }

    private function obtenerAlumnoBarranca($codigoAlumno)
    {
        return DB::connection('barranca')
            ->table('Alumno')
            ->where('Alumno', $codigoAlumno)
            ->first();
    }

    private function obtenerAlumnoProduccion($codigoAlumno)
    {
        return DB::connection('sqlsrv')
            ->table('Alumno')
            ->where('Alumno', $codigoAlumno)
            ->first();
    }

    private function obtenerRendimientosBarranca($codigoAlumno)
    {
        return DB::connection('barranca')
            ->table('Rendimiento')
            ->where('Alumno', $codigoAlumno)
            ->orderBy('Semestre')
            ->get();
    }

    private function existeCurriculaProduccion($escuela, $curricula)
    {
        return DB::connection('sqlsrv')
            ->table('Curricula')
            ->where('Escuela', $escuela)
            ->where('Curricula', $curricula)
            ->exists();
    }

    private function existeCursoProduccion($escuela, $curricula, $curso)
    {
        return DB::connection('sqlsrv')
            ->table('Curso')
            ->where('Escuela', $escuela)
            ->where('Curricula', $curricula)
            ->where('Curso', $curso)
            ->exists();
    }

    private function existeRendimientoProduccion($rendimiento, $codigoAlumno)
    {
        return DB::connection('sqlsrv')
            ->table('Rendimiento')
            ->where('Alumno', $codigoAlumno)
            ->where('Escuela', $rendimiento->Escuela)
            ->where('Curricula', $rendimiento->Curricula)
            ->where('Curso', $rendimiento->Curso)
            ->where('Semestre', $rendimiento->Semestre)
            ->where('Seccion', $rendimiento->Seccion)
            ->where('Grupo', $rendimiento->Grupo)
            ->where('TipoAprobado', 'B')
            ->where('Vez', $rendimiento->Vez)
            ->exists();
    }

    private function insertarAlumnoProduccion($alumnoBarranca)
    {
        $data = $this->filtrarColumnasPermitidas('Alumno', (array) $alumnoBarranca);
        DB::connection('sqlsrv')->table('Alumno')->insert($data);
    }

    private function insertarCurriculaSiFalta($escuela, $curricula)
    {
        if ($this->existeCurriculaProduccion($escuela, $curricula)) {
            return false;
        }

        $curriculaBarranca = DB::connection('barranca')
            ->table('Curricula')
            ->where('Escuela', $escuela)
            ->where('Curricula', $curricula)
            ->first();

        if (!$curriculaBarranca) {
            return false;
        }

        $data = $this->filtrarColumnasPermitidas('Curricula', (array) $curriculaBarranca);
        DB::connection('sqlsrv')->table('Curricula')->insert($data);

        return true;
    }

    private function insertarCursoSiFalta($escuela, $curricula, $curso)
    {
        if ($this->existeCursoProduccion($escuela, $curricula, $curso)) {
            return false;
        }

        $cursoBarranca = DB::connection('barranca')
            ->table('Curso')
            ->where('Escuela', $escuela)
            ->where('Curricula', $curricula)
            ->where('Curso', $curso)
            ->first();

        if (!$cursoBarranca) {
            return false;
        }

        $data = $this->filtrarColumnasPermitidas('Curso', (array) $cursoBarranca);
        DB::connection('sqlsrv')->table('Curso')->insert($data);

        return true;
    }

    private function insertarRendimientoProduccion($rendimientoBarranca, $codigoAlumno, $usuarioId = null)
    {
        $data = (array) $rendimientoBarranca;
        unset($data['Rendimiento']);
        $data['Alumno'] = $codigoAlumno;
        $data['TipoAprobado'] = 'B';
        $data['UsuarioRegistro'] = $usuarioId ?: ($data['UsuarioRegistro'] ?? null);
        $data = $this->filtrarColumnasPermitidas('Rendimiento', $data);

        DB::connection('sqlsrv')->table('Rendimiento')->insert($data);
    }

    private function filtrarColumnasPermitidas($tabla, array $data)
    {
        $columnas = $this->obtenerColumnas('sqlsrv', $tabla);

        $filtrados = [];
        foreach ($columnas as $columna) {
            if (array_key_exists($columna, $data)) {
                $filtrados[$columna] = $data[$columna];
            }
        }

        return $filtrados;
    }

    private function obtenerColumnas($connection, $tabla)
    {
        $cacheKey = $connection . ':' . $tabla;
        if (isset($this->columnCache[$cacheKey])) {
            return $this->columnCache[$cacheKey];
        }

        $columns = DB::connection($connection)->select(
            'SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = ?',
            [$tabla]
        );

        $this->columnCache[$cacheKey] = collect($columns)
            ->pluck('COLUMN_NAME')
            ->toArray();

        return $this->columnCache[$cacheKey];
    }
}
