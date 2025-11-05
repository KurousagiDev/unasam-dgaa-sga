<?php

namespace App\Http\Controllers;

use App\Models\Sga\EscuelaCicloCredito;
use App\Escuela;
use App\Curricula;
use App\Ciclo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EscuelaCicloCreditoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Obtener datos para los filtros
        $escuelas = Escuela::orderBy('nombre')->get();
        $curriculas = collect();
        $ciclos = Ciclo::orderBy('id')->get();
        $creditos = collect();

        $ciclos = $ciclos->map(function ($ciclo) {
            $ciclo->Ciclo = trim($ciclo->Ciclo);
            return $ciclo;
        });

        // Solo cargar datos si se han seleccionado escuela y curricula
        if ($request->has('escuela_id') && !empty($request->escuela_id) && 
            $request->has('curricula') && !empty($request->curricula)) {
            
            $query = EscuelaCicloCredito::with(['escuela', 'ciclo'])
                ->porEscuela($request->escuela_id)
                ->porCurricula($request->curricula);

            // Filtro por ciclo si está seleccionado
            if ($request->has('ciclo_id') && !empty($request->ciclo_id)) {
                $query->porCiclo($request->ciclo_id);
            }

            $creditos = $query->orderBy('ciclo_id')->get();
            
            // Obtener curriculas de la escuela seleccionada usando la consulta correcta
            $curriculas = Curricula::whereRaw('CAST(Escuela AS INT) = ?', [$request->escuela_id])
                ->orderBy('Curricula', 'desc')
                ->get();
        }
        
        return view('app.escuela-ciclo-creditos.index', compact(
            'creditos', 
            'escuelas', 
            'curriculas', 
            'ciclos'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $escuelas = Escuela::orderBy('nombre')->get();
        $curriculas = collect();
        $ciclos = Ciclo::orderBy('Valor')->get();

        // Si hay una escuela preseleccionada, obtener sus curriculas
        if ($request->has('escuela_id') && !empty($request->escuela_id)) {
            $curriculas = Curricula::whereRaw('CAST(Escuela AS INT) = ?', [$request->escuela_id])
                ->orderBy('Curricula', 'desc')
                ->get();
        }

        return view('app.escuela-ciclo-creditos.create', compact(
            'escuelas', 
            'curriculas', 
            'ciclos'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'escuela_id' => 'required',
            'ciclo_id' => 'required',
            'obligatorios' => 'required|integer|min:0',
            'electivos' => 'required|integer|min:0',
            'desde' => 'required|integer|min:0',
            'hasta' => 'required|integer|min:0',
            'curricula' => 'required|string'
        ]);

        // Validación manual para hasta >= desde
        if ($request->hasta < $request->desde) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['hasta' => 'El valor "Hasta" debe ser mayor o igual que "Desde".']);
        }

        // Verificar que no exista un registro duplicado
        $existe = EscuelaCicloCredito::where('escuela_id', $request->escuela_id)
            ->where('ciclo_id', $request->ciclo_id)
            ->where('curricula', $request->curricula)
            ->exists();

        if ($existe) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ya existe un registro para esta combinación de escuela, ciclo y curricula.']);
        }

        EscuelaCicloCredito::create($request->all());

        return redirect()->route('escuela-ciclo-creditos.index')
            ->with('success', 'Créditos de escuela-ciclo creados exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EscuelaCicloCredito $escuelaCicloCredito)
    {
        $escuelaCicloCredito->load(['escuela', 'ciclo']);
        
        return view('app.escuela-ciclo-creditos.show', compact('escuelaCicloCredito'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EscuelaCicloCredito $escuelaCicloCredito)
    {
        $escuelaCicloCredito->load(['escuela', 'ciclo']);
        
        $escuelas = Escuela::orderBy('nombre')->get();
        $curriculas = Curricula::whereRaw('CAST(Escuela AS INT) = ?', [$escuelaCicloCredito->escuela_id])
            ->orderBy('Curricula', 'desc')
            ->get();
        $ciclos = Ciclo::orderBy('Valor')->get();

        return view('app.escuela-ciclo-creditos.edit', compact(
            'escuelaCicloCredito',
            'escuelas', 
            'curriculas', 
            'ciclos'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EscuelaCicloCredito $escuelaCicloCredito)
    {
        $this->validate($request, [
            'escuela_id' => 'required',
            'ciclo_id' => 'required',
            'obligatorios' => 'required|integer|min:0',
            'electivos' => 'required|integer|min:0',
            'desde' => 'required|integer|min:0',
            'hasta' => 'required|integer|min:0',
            'curricula' => 'required|string'
        ]);

        // Validación manual para hasta >= desde
        if ($request->hasta < $request->desde) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['hasta' => 'El valor "Hasta" debe ser mayor o igual que "Desde".']);
        }

        // Verificar que no exista un registro duplicado (excluyendo el actual)
        $existe = EscuelaCicloCredito::where('escuela_id', $request->escuela_id)
            ->where('ciclo_id', $request->ciclo_id)
            ->where('curricula', $request->curricula)
            ->where('id', '!=', $escuelaCicloCredito->id)
            ->exists();

        if ($existe) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ya existe un registro para esta combinación de escuela, ciclo y curricula.']);
        }

        $escuelaCicloCredito->update($request->all());

        return redirect()->route('escuela-ciclo-creditos.index')
            ->with('success', 'Créditos de escuela-ciclo actualizados exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EscuelaCicloCredito $escuelaCicloCredito)
    {
        $escuelaCicloCredito->delete();

        return redirect()->route('escuela-ciclo-creditos.index')
            ->with('success', 'Créditos de escuela-ciclo eliminados exitosamente.');
    }

    /**
     * Obtener curriculas de una escuela específica (AJAX)
     */
    public function getCurriculas(Request $request)
    {
        $escuela_id = $request->escuela_id;
        
        if (!$escuela_id) {
            return response()->json([]);
        }

        $curriculas = Curricula::whereRaw('CAST(Escuela AS INT) = ?', [$escuela_id])
            ->orderBy('Curricula', 'desc')
            ->get(['Curricula', 'Curricula as text']);

        return response()->json($curriculas);
    }

    /**
     * Obtener créditos en formato JSON (AJAX)
     */
    public function getCreditos(Request $request)
    {
        $query = EscuelaCicloCredito::with(['escuela', 'ciclo']);

        // Filtro por escuela
        if ($request->has('escuela_id') && !empty($request->escuela_id)) {
            $query->porEscuela($request->escuela_id);
        }

        // Filtro por curricula
        if ($request->has('curricula') && !empty($request->curricula)) {
            $query->porCurricula($request->curricula);
        }

        // Filtro por ciclo
        if ($request->has('ciclo_id') && !empty($request->ciclo_id)) {
            $query->porCiclo($request->ciclo_id);
        }

        $creditos = $query->orderBy('ciclo_id')->get();

        return response()->json($creditos);
    }

    /**
     * Guardar o actualizar créditos (AJAX)
     */
    public function saveCredito(Request $request)
    {
        $this->validate($request, [
            'escuela_id' => 'required',
            'ciclo_id' => 'required',
            'obligatorios' => 'required|integer|min:0',
            'electivos' => 'required|integer|min:0',
            'desde' => 'required|integer|min:0',
            'hasta' => 'required|integer|min:0',
            'curricula' => 'required|string'
        ]);

        // Validación manual para hasta >= desde
        if ($request->hasta < $request->desde) {
            return response()->json([
                'success' => false,
                'message' => 'El valor "Hasta" debe ser mayor o igual que "Desde".'
            ], 422);
        }

        $data = $request->all();
        
        if ($request->has('id') && !empty($request->id)) {
            // Actualizar registro existente
            $credito = EscuelaCicloCredito::find($request->id);
            if (!$credito) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registro no encontrado.'
                ], 404);
            }

            // Verificar duplicados (excluyendo el actual)
            $existe = EscuelaCicloCredito::where('escuela_id', $request->escuela_id)
                ->where('ciclo_id', $request->ciclo_id)
                ->where('curricula', $request->curricula)
                ->where('id', '!=', $request->id)
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un registro para esta combinación de escuela, ciclo y curricula.'
                ], 422);
            }

            $credito->update($data);
            $message = 'Créditos actualizados exitosamente.';
        } else {
            // Crear nuevo registro
            $existe = EscuelaCicloCredito::where('escuela_id', $request->escuela_id)
                ->where('ciclo_id', $request->ciclo_id)
                ->where('curricula', $request->curricula)
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un registro para esta combinación de escuela, ciclo y curricula.'
                ], 422);
            }

            $credito = EscuelaCicloCredito::create($data);
            $message = 'Créditos creados exitosamente.';
        }

        // Cargar relaciones
        $credito->load(['escuela', 'ciclo']);

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $credito
        ]);
    }

    /**
     * Eliminar crédito (AJAX)
     */
    public function deleteCredito(Request $request)
    {
        $credito = EscuelaCicloCredito::find($request->id);
        
        if (!$credito) {
            return response()->json([
                'success' => false,
                'message' => 'Registro no encontrado.'
            ], 404);
        }

        $credito->delete();

        return response()->json([
            'success' => true,
            'message' => 'Créditos eliminados exitosamente.'
        ]);
    }
}
