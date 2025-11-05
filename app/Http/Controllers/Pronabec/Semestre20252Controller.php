<?php

namespace App\Http\Controllers\Pronabec;

use App\Http\Controllers\Controller;
use App\Models\Pronabec\Semestre20252;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Semestre20252Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Semestre20252::query();

        // Filtro por código
        if ($request->has('codigo') && !empty($request->codigo)) {
            $query->porCodigo($request->codigo);
        }

        // Filtro por DNI
        if ($request->has('dni') && !empty($request->dni)) {
            $query->porDni($request->dni);
        }

        // Filtro por alumno
        if ($request->has('alumno') && !empty($request->alumno)) {
            $query->porAlumno($request->alumno);
        }

        // Filtro por escuela
        if ($request->has('escuela') && !empty($request->escuela)) {
            $query->porEscuela($request->escuela);
        }

        // Filtro por facultad
        if ($request->has('facultad') && !empty($request->facultad)) {
            $query->porFacultad($request->facultad);
        }

        // Búsqueda general
        if ($request->has('buscar') && !empty($request->buscar)) {
            $query->buscar($request->buscar);
        }

        // Si no hay filtros aplicados, limitar a 15 registros
        $tieneFiltros = $request->has('codigo') && !empty($request->codigo) ||
                        $request->has('dni') && !empty($request->dni) ||
                        $request->has('alumno') && !empty($request->alumno) ||
                        $request->has('escuela') && !empty($request->escuela) ||
                        $request->has('facultad') && !empty($request->facultad) ||
                        $request->has('buscar') && !empty($request->buscar);

        if ($tieneFiltros) {
            $registros = $query->orderBy('alumno')->paginate(20);
        } else {
            $registros = $query->orderBy('alumno')->limit(15)->get();
        }

        // Obtener datos para los filtros
        $escuelas = Semestre20252::select('escuela')
            ->distinct()
            ->orderBy('escuela')
            ->pluck('escuela');

        $facultades = Semestre20252::select('facultad')
            ->distinct()
            ->orderBy('facultad')
            ->pluck('facultad');

        return view('app.pronabec.semestre20252.index', compact(
            'registros', 
            'escuelas', 
            'facultades'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $escuelas = Semestre20252::select('escuela')
            ->distinct()
            ->orderBy('escuela')
            ->pluck('escuela');

        $facultades = Semestre20252::select('facultad')
            ->distinct()
            ->orderBy('facultad')
            ->pluck('facultad');

        return view('app.pronabec.semestre20252.create', compact(
            'escuelas', 
            'facultades'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'puesto_20251' => 'integer|min:0',
            'ciclo_20251' => 'integer|min:0',
            'ponderado_20251' => 'numeric|min:0',
            'orden_merito_20251' => 'string|max:255',
            'ciclo_20252' => 'integer|min:0',
            'ponderado_20252' => 'numeric|min:0'
        ]);

        // Verificar que no exista un registro duplicado
        $existe = Semestre20252::where('codigo', $request->codigo)
            ->orWhere('dni', $request->dni)
            ->exists();

        if ($existe) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ya existe un registro con este código o DNI.']);
        }

        Semestre20252::create($request->all());

        return redirect()->route('pronabec.semestre20252.index')
            ->with('success', 'Registro creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Semestre20252 $semestre20252)
    {
        return view('app.pronabec.semestre20252.show', compact('semestre20252'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Semestre20252 $semestre20252)
    {
        return view('app.pronabec.semestre20252.edit', compact('semestre20252'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Semestre20252 $semestre20252)
    {
        $this->validate($request, [
            'puesto_20251' => 'integer|min:0',
            'ciclo_20251' => 'integer|min:0',
            'ponderado_20251' => 'numeric|min:0',
            'orden_merito_20251' => 'string|max:255',
            'ciclo_20252' => 'integer|min:0',
            'ponderado_20252' => 'numeric|min:0'
        ]);

        // Verificar que no exista un registro duplicado (excluyendo el actual)
        $existe = Semestre20252::where(function($q) use ($request) {
                $q->where('codigo', $request->codigo)
                  ->orWhere('dni', $request->dni);
            })
            ->where('id', '!=', $semestre20252->id)
            ->exists();

        if ($existe) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ya existe un registro con este código o DNI.']);
        }

        $semestre20252->update($request->all());

        return redirect()->route('pronabec.semestre20252.index')
            ->with('success', 'Registro actualizado exitosamente.');
    }

    /**
     * Obtener datos en formato JSON (AJAX)
     */
    public function getData(Request $request)
    {
        $query = Semestre20252::query();

        // Filtro por código
        if ($request->has('codigo') && !empty($request->codigo)) {
            $query->porCodigo($request->codigo);
        }

        // Filtro por DNI
        if ($request->has('dni') && !empty($request->dni)) {
            $query->porDni($request->dni);
        }

        // Filtro por alumno
        if ($request->has('alumno') && !empty($request->alumno)) {
            $query->porAlumno($request->alumno);
        }

        // Filtro por escuela
        if ($request->has('escuela') && !empty($request->escuela)) {
            $query->porEscuela($request->escuela);
        }

        // Filtro por facultad
        if ($request->has('facultad') && !empty($request->facultad)) {
            $query->porFacultad($request->facultad);
        }

        // Búsqueda general
        if ($request->has('buscar') && !empty($request->buscar)) {
            $query->buscar($request->buscar);
        }

        // Aplicar la misma lógica de límite que en el método index
        $tieneFiltros = $request->has('codigo') && !empty($request->codigo) ||
                        $request->has('dni') && !empty($request->dni) ||
                        $request->has('alumno') && !empty($request->alumno) ||
                        $request->has('escuela') && !empty($request->escuela) ||
                        $request->has('facultad') && !empty($request->facultad) ||
                        $request->has('buscar') && !empty($request->buscar);

        if ($tieneFiltros) {
            $registros = $query->orderBy('alumno')->get();
        } else {
            $registros = $query->orderBy('alumno')->limit(15)->get();
        }

        return response()->json($registros);
    }

    /**
     * Guardar o actualizar registro (AJAX)
     */
    public function saveRegistro(Request $request)
    {
        $this->validate($request, [
            'puesto_20251' => 'integer|min:0',
            'ciclo_20251' => 'integer|min:0',
            'ponderado_20251' => 'numeric|min:0',
            'orden_merito_20251' => 'string|max:255',
            'ciclo_20252' => 'integer|min:0',
            'ponderado_20252' => 'numeric|min:0'
        ]);

        $data = $request->all();
        
        if ($request->has('id') && !empty($request->id)) {
            // Actualizar registro existente
            $registro = Semestre20252::find($request->id);
            if (!$registro) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registro no encontrado.'
                ], 404);
            }

            // Verificar duplicados (excluyendo el actual)
            $existe = Semestre20252::where(function($q) use ($request) {
                    $q->where('codigo', $request->codigo)
                      ->orWhere('dni', $request->dni);
                })
                ->where('id', '!=', $request->id)
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un registro con este código o DNI.'
                ], 422);
            }

            $registro->update($data);
            $message = 'Registro actualizado exitosamente.';
        } else {
            // Crear nuevo registro
            $existe = Semestre20252::where('codigo', $request->codigo)
                ->orWhere('dni', $request->dni)
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un registro con este código o DNI.'
                ], 422);
            }

            $registro = Semestre20252::create($data);
            $message = 'Registro creado exitosamente.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $registro
        ]);
    }
}
