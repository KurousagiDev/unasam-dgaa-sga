<?php

namespace App\Http\Controllers\Pronabec;

use App\Http\Controllers\Controller;
use App\Models\Pronabec\Semestre20252;
use App\Alumno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
            'codigo' => 'required|string|max:255',
            'dni' => 'required|string|max:255',
            'alumno' => 'required|string|max:255',
            'escuela' => 'required|string|max:255',
            'facultad' => 'required|string|max:255',
            'sede' => 'string|max:255',
            'duracion' => 'string|max:255',
            'duracion_semestres' => 'integer|min:0',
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

        $registro = Semestre20252::create($request->all());

        // Actualizar el campo pronabec en el modelo Alumno
        $this->actualizarPronabecAlumno($request->codigo);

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

        // Actualizar el campo pronabec en el modelo Alumno
        $codigo = $request->codigo ?? $semestre20252->codigo;
        $this->actualizarPronabecAlumno($codigo);

        return redirect()->route('pronabec.semestre20252.index')
            ->with('success', 'Registro actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Semestre20252 $semestre20252)
    {
        try {
            $semestre20252->delete();
            
            return redirect()->route('pronabec.semestre20252.index')
                ->with('success', 'Registro eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Error al eliminar el registro: ' . $e->getMessage()]);
        }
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
            
            // Actualizar el campo pronabec en el modelo Alumno
            $codigo = $request->codigo ?? $registro->codigo;
            $this->actualizarPronabecAlumno($codigo);
            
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
            
            // Actualizar el campo pronabec en el modelo Alumno
            $this->actualizarPronabecAlumno($request->codigo);
            
            $message = 'Registro creado exitosamente.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $registro
        ]);
    }

    /**
     * Actualizar masivamente el campo pronabec en el modelo Alumno
     * para todos los alumnos cuyo código esté en Semestre20252
     */
    public function actualizarPronabecMasivo()
    {
        try {
            // Obtener todos los códigos únicos de Semestre20252
            $codigos = Semestre20252::select('codigo')
                ->distinct()
                ->whereNotNull('codigo')
                ->where('codigo', '!=', '')
                ->pluck('codigo')
                ->toArray();

            if (empty($codigos)) {
                return redirect()->route('pronabec.semestre20252.index')
                    ->with('warning', 'No se encontraron códigos en Semestre20252 para actualizar.');
            }

            // Actualizar todos los alumnos cuyo código (campo Alumno) esté en la lista
            $actualizados = Alumno::whereIn('Alumno', $codigos)
                ->update(['pronabec' => 1]);

            return redirect()->route('pronabec.semestre20252.index')
                ->with('success', "Se actualizaron {$actualizados} registros de alumnos con pronabec = 1.");
        } catch (\Exception $e) {
            Log::error('Error al actualizar masivamente campo pronabec en Alumno: ' . $e->getMessage());
            return redirect()->route('pronabec.semestre20252.index')
                ->withErrors(['error' => 'Error al actualizar los registros: ' . $e->getMessage()]);
        }
    }

    /**
     * Actualizar el campo pronabec en el modelo Alumno
     */
    private function actualizarPronabecAlumno($codigo)
    {
        if (empty($codigo)) {
            return;
        }

        try {
            // Buscar el alumno por el campo Alumno usando el código
            Alumno::where('Alumno', $codigo)->update(['pronabec' => 1]);
        } catch (\Exception $e) {
            // Log del error pero no interrumpir el flujo principal
            Log::warning('Error al actualizar campo pronabec en Alumno: ' . $e->getMessage());
        }
    }
}
