<?php

namespace Certificados\Http\Controllers\Alumno;

use App\Alumno;
use App\Http\Controllers\Controller;
use App\Traits\AsignaVariables;
use Certificados\Models\Tramite;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * Controlador para que el alumno gestione sus solicitudes de certificado
 */
class SolicitudController extends Controller
{
    use AsignaVariables;

    /**
     * Muestra la página principal de solicitudes de certificado
     * 
     * @param  \App\Alumno  $alumno
     * @return \Illuminate\View\View
     */
    public function index(Alumno $alumno)
    {
        // Buscar trámite activo del semestre actual (no emitido ni anulado)
        $tramiteActual = Tramite::where('alumno_id', $alumno->alumno)
            ->where('semestre', config('settings.semestre'))
            ->whereIn('estado', ['REGISTRADO', 'OBSERVADO'])
            ->with('cursos', 'versiones')
            ->first();

        // Buscar último trámite emitido o completado (si no hay activo)
        $tramiteCompletado = null;
        if (!$tramiteActual) {
            $tramiteCompletado = Tramite::where('alumno_id', $alumno->alumno)
                ->whereNotIn('estado', ['ANULADO'])
                ->with('cursos', 'versiones')
                ->orderBy('fecha', 'desc')
                ->first();
        }

        return view('certificados::app.alumno.solicitudes.index', compact('alumno', 'tramiteActual', 'tramiteCompletado'));
    }

    /**
     * Muestra el formulario para crear una nueva solicitud de certificado
     *
     * @param  \App\Alumno  $alumno
     * @return \Illuminate\View\View
     */
    public function create(Alumno $alumno)
    {
        // Obtener cursos del alumno para selección en certificado parcial
        $resultados = DB::connection('sqlsrv')->select(
            'EXEC sga.kw_alumno_rci ?',
            [$alumno->getId()]
        );
        $cursos = $this->convierteConsultaAObjeto($resultados);

        // Agrupar cursos por ciclo
        $ciclos = $cursos->groupBy(function ($curso) {
            return $curso->ciclo->valor ?? 0;
        })->map(function ($cursosCiclo, $cicloValor) {
            $primerCurso = $cursosCiclo->first();
            return (object)[
                'datos' => (object)[
                    'valor'  => $cicloValor,
                    'romano' => $primerCurso->ciclo->romano ?? $cicloValor,
                ],
                'cursos' => $cursosCiclo,
            ];
        })->sortBy('datos.valor')->values();

        return view('certificados::app.alumno.solicitudes.create', compact('alumno', 'ciclos'));
    }

    /**
     * Registra una nueva solicitud de certificado (trámite).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Alumno  $alumno
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, Alumno $alumno): JsonResponse
    {
        // Validación manual para Laravel 5.2
        $validator = Validator::make($request->all(), [
            'tipo_certificado' => 'required|in:completo,parcial',
            'foto'             => 'required|image|max:5120',
            'cursos'           => 'array',
            'cursos.*'         => 'integer',
        ], [
            'foto.required' => 'Debe cargar una foto.',
            'foto.image'    => 'El archivo debe ser una imagen.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Validar que no tenga un trámite en curso (REGISTRADO u OBSERVADO)
        $tramiteEnCurso = Tramite::where('alumno_id', $alumno->alumno)
            ->where('semestre', config('settings.semestre'))
            ->whereIn('estado', ['REGISTRADO', 'OBSERVADO'])
            ->first();

        if ($tramiteEnCurso) {
            return response()->json([
                'success' => false,
                'message' => 'Ya tiene una solicitud en curso para este semestre. Estado: ' . $tramiteEnCurso->estado,
                'tramite_existente' => [
                    'id'      => $tramiteEnCurso->id,
                    'tipo'    => $tramiteEnCurso->tipo,
                    'estado'  => $tramiteEnCurso->estado,
                    'fecha'   => $tramiteEnCurso->fecha,
                ],
            ], 422);
        }

        DB::beginTransaction();
        
        try {
            // 1. Guardar la foto (Laravel 5.2 style)
            $foto = $request->file('foto');
            $nombreFoto = 'foto_' . $alumno->getId() . '_' . time() . '.' . $foto->getClientOriginalExtension();
            
            // Crear directorio si no existe
            $destinoPath = storage_path('app/public/certificados/fotos');
            if (!file_exists($destinoPath)) {
                mkdir($destinoPath, 0755, true);
            }
            
            // Mover archivo
            $foto->move($destinoPath, $nombreFoto);
            $fotoPath = 'certificados/fotos/' . $nombreFoto;
            
            // 2. Determinar el tipo de certificado
            $tipo = $request->tipo_certificado === 'completo' ? 'COMPLETO' : 'PARCIAL';
            
            // 3. Crear el trámite
            $tramite = Tramite::create([
                'alumno_id' => $alumno->alumno,
                'semestre'  => config('settings.semestre'),
                'tipo'      => $tipo,
                'estado'    => 'REGISTRADO',
                'user_id'   => user()->getId(),
                'user_type' => get_class(user()),
                'foto_url'  => $fotoPath,
                'fecha'     => date('Y-m-d H:i:s'),
            ]);

            // 4. Si es parcial, asociar los cursos seleccionados
            if ($tipo === 'PARCIAL' && $request->has('cursos') && !empty($request->cursos)) {
                $tramite->cursos()->attach($request->cursos);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Solicitud de certificado registrada correctamente.',
                'tramite' => [
                    'id'      => $tramite->id,
                    'tipo'    => $tramite->tipo,
                    'estado'  => $tramite->estado,
                    'semestre' => $tramite->semestre,
                ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Si se guardó la foto, eliminarla
            if (isset($fotoPath) && isset($nombreFoto)) {
                $archivoFoto = storage_path('app/public/' . $fotoPath);
                if (file_exists($archivoFoto)) {
                    @unlink($archivoFoto);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al registrar la solicitud. Por favor, intente nuevamente.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Lista cursos disponibles para certificado parcial (selección de cursos).
     * Obtiene los cursos del alumno vía sga.kw_alumno_rci.
     *
     * @param  \App\Alumno  $alumno
     * @return \Illuminate\Http\JsonResponse
     */
    public function cursos(Alumno $alumno): JsonResponse
    {
        $resultados = DB::connection('sqlsrv')->select(
            'EXEC sga.kw_alumno_rci ?',
            [$alumno->getId()]
        );
        $cursos = $this->convierteConsultaAObjeto($resultados);

        // Filtrar solo cursos aprobados para el certificado
        $cursosAprobados = $cursos->filter(function ($curso) {
            return isset($curso->aprobado) && $curso->aprobado === true;
        });

        $opciones = $cursosAprobados->map(function ($curso) {
            return [
                'id'    => $curso->id,
                'label' => ($curso->codigo ?? '') . ' - ' . ($curso->nombre ?? ''),
            ];
        })->values()->all();

        return response()->json(['cursos' => $opciones]);
    }
}
