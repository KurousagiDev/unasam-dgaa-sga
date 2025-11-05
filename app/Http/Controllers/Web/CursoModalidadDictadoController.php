<?php

namespace App\Http\Controllers\Web;

use App\DepartamentoAcademico;
use App\Escuela;
use App\Semestre;
use App\Models\CursoSemestreModalidadDictado;
use DB;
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
            'separaciones' => 'nullable|integer|min:1|max:4'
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
    public function createMensual($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->inicializarSemestre($request);
        
        // Obtener lista de semestres
        $semestres = Semestre::select('Semestre', 'nombre')->orderBy('Semestre', 'Desc')->get();
        
        // Datos mock para cursos (se reemplazará con datos reales después)
        $cursos = [];
        
        return view('app.cargas.create-mensual', compact('departamento', 'semestre', 'semestres', 'cursos'));
    }
}

