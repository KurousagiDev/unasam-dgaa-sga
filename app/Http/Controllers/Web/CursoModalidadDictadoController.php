<?php

namespace App\Http\Controllers\Web;

use App\DepartamentoAcademico;
use App\Curso;
use App\Semestre;
use App\Trabajador;
use App\Models\CursoSemestreModalidadDictado;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Traits\AsignaVariables;
use App\Http\Controllers\Controller;

class CursoModalidadDictadoController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
    }

    /**
     * Muestra la vista principal para gestionar la modalidad de dictado de cursos
     */
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = Semestre::select('Semestre', 'nombre')->orderBy('Semestre', 'Desc')->get();
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();

        return view('app.curso-modalidad-dictado.index', compact('semestre', 'semestres', 'escuelas'));
    }

    /**
     * Obtiene los cursos según semestre, escuela y currícula
     */
    public function getCursos(Request $request)
    {
        $this->validate($request, [
            'semestre' => 'required',
            'escuela' => 'required',
            'curricula' => 'required'
        ]);

        $semestre = $request->semestre;
        $escuela = $request->escuela;
        $curricula = $request->curricula;

        try {
            $cursos = DB::connection('sqlsrv')->select(
                'EXEC sga.kw_escuela_cursos_listar_por_modalidad ?, ?, ?',
                [$semestre, $escuela, $curricula]
            );

            $cursos = $this->convierteConsultaAObjeto($cursos);

            return response()->json([
                'success' => true,
                'data' => $cursos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar los cursos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene las currículas de una escuela
     */
    public function getCurriculas(Request $request)
    {
        $this->validate($request, [
            'escuela' => 'required'
        ]);

        $escuela = $request->escuela;

        try {
            $curriculas = DB::connection('sqlsrv')
                ->table('Curricula')
                ->select('Curricula')
                ->where('Escuela', $escuela)
                ->where('Activo', 1)
                ->orderBy('Curricula', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $curriculas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar las currículas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Guarda o actualiza la modalidad de dictado de un curso
     */
    public function guardarModalidad(Request $request)
    {
        $this->validate($request, [
            'curso_id' => 'required|integer',
            'semestre' => 'required',
            'es_mensual' => 'required|boolean',
            'separaciones' => 'integer|min:1|max:4'
        ]);

        try {
            DB::beginTransaction();

            $cursoId = $request->curso_id;
            $semestre = $request->semestre;
            $esMensual = $request->es_mensual;
            $separaciones = $request->separaciones;

            // Buscar si existe un registro
            $modalidad = CursoSemestreModalidadDictado::where('curso_id', $cursoId)
                ->where('semestre', $semestre)
                ->first();

            if ($esMensual) {
                // Si es mensual, crear o actualizar el registro
                if (!$separaciones || $separaciones < 1) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Debe especificar el número de separaciones para cursos mensuales'
                    ], 422);
                }

                if ($modalidad) {
                    $modalidad->separaciones = $separaciones;
                    $modalidad->save();
                } else {
                    CursoSemestreModalidadDictado::create([
                        'curso_id' => $cursoId,
                        'semestre' => $semestre,
                        'separaciones' => $separaciones
                    ]);
                }

                $mensaje = 'Curso configurado como mensual con ' . $separaciones . ' separación(es)';
            } else {
                // Si es semestral, eliminar el registro si existe
                if ($modalidad) {
                    $modalidad->delete();
                }

                $mensaje = 'Curso configurado como semestral';
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $mensaje
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la modalidad: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Muestra la vista para crear carga mensual
     */
    public function createMensual(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        
        // Obtener lista de semestres
        $semestres = Semestre::select('Semestre', 'nombre')->orderBy('Semestre', 'Desc')->get();
        
        // Obtener lista de departamentos
        $departamentos = DepartamentoAcademico::select('id', 'nombre')
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get();
        
        return view('app.cargas.create-mensual', compact('semestre', 'semestres', 'departamentos'));
    }

    /**
     * Obtiene los cursos mensuales de un departamento
     */
    public function getCursosMensuales(Request $request)
    {
        $this->validate($request, [
            'semestre' => 'required',
            'departamento_id' => 'required|integer'
        ]);

        $semestre = $request->semestre;
        $departamentoId = $request->departamento_id;

        try {
            // Obtener cursos mensuales del departamento usando el procedimiento almacenado
            $cursos = DB::connection('sqlsrv')->select(
                'EXEC sga.kw_departamento_carga_create_por_modalidad_mensual ?,?',
                [$departamentoId, $semestre]
            );

            // Procesar los cursos usando el trait AsignaVariables
            $cursosProcesados = $this->convierteConsultaAObjeto($cursos);

            return response()->json([
                'success' => true,
                'data' => $cursosProcesados
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar los cursos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Muestra la vista para gestionar la carga mensual de un curso específico
     */
    public function gestionarCargaMensual(Request $request)
    {
        $this->validate($request, [
            'semestre' => 'required',
            'curso_id' => 'required|integer',
        ]);

        $semestre = $request->semestre;
        $cursoId = $request->curso_id;
        
        // Obtener información del curso
        $curso = Curso::where('id', $cursoId)
            ->firstOrFail();

        $departamento = $curso->departamento;
        $escuela = $curso->escuela;
        
        // Obtener la configuración de modalidad (separaciones)
        $modalidad = CursoSemestreModalidadDictado::where('curso_id', $cursoId)
            ->where('semestre', $semestre)
            ->first();

        if (!$modalidad) {
            return redirect()->route('departamento.cargas.createMensual')
                ->with('error', 'El curso no está configurado como mensual para este semestre');
        }

        // Obtener docentes disponibles
        $docentes = $this->fetchDocentes($departamento, $semestre);

        return view('app.cargas.gestionar-mensual', compact(
            'semestre',
            'departamento',
            'escuela',
            'curso',
            'modalidad',
            'docentes'
        ));
    }

    /**
     * Obtiene los docentes disponibles del departamento para el semestre
     */
    private function fetchDocentes($departamento, $semestre)
    {
        // Obtener trabajadores del semestre
        $docentes_semestre = DB::connection('sqlsrv')
            ->table('sga.semestre_trabajador')
            ->select('trabajador_id')
            ->where('semestre_id', $semestre)
            ->pluck('trabajador_id');

        // Obtener docentes del departamento que están en el semestre
        $docentes = $departamento->trabajadores()
            ->select('id', 'Trabajador', 'NombreCompleto')
            ->whereIn('id', $docentes_semestre)
            ->orderBy('NombreCompleto')
            ->get();

        // Si es administrador, obtener todos los docentes
        if (user()->administrador()) {
            $docentes = Trabajador::select('id', 'Trabajador', 'NombreCompleto')
                ->orderBy('NombreCompleto')
                ->get();
        }

        return $docentes;
    }
}

