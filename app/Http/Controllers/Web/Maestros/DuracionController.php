<?php

namespace App\Http\Controllers\Web\Maestros;

use App\Http\Controllers\Controller;
use App\Models\Sga\Duracion;
use Illuminate\Http\Request;
use Session;

class DuracionController extends Controller
{
    public function index()
    {
        $duraciones = Duracion::orderBy('semestre', 'desc')->get();

        return view('pages.duraciones.index', compact('duraciones'));
    }

    public function create()
    {
        return view('pages.duraciones.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'semestre' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
        ]);

        if ($request->get('fecha_fin') < $request->get('fecha_inicio')) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['fecha_fin' => 'La fecha de fin debe ser mayor o igual a la fecha de inicio.']);
        }

        if (Duracion::where('semestre', $request->get('semestre'))->exists()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['semestre' => 'Ya existe una duración para este semestre.']);
        }

        Duracion::create($request->only('semestre', 'fecha_inicio', 'fecha_fin'));

        Session::flash('flash_message', 'Duración creada correctamente.');

        return redirect()->route('duraciones.index');
    }

    public function edit($id)
    {
        $duracion = Duracion::findOrFail($id);

        return view('pages.duraciones.edit', compact('duracion'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'semestre' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
        ]);

        if ($request->get('fecha_fin') < $request->get('fecha_inicio')) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['fecha_fin' => 'La fecha de fin debe ser mayor o igual a la fecha de inicio.']);
        }

        $duracion = Duracion::findOrFail($id);

        $duplicado = Duracion::where('semestre', $request->get('semestre'))
            ->where('id', '!=', $duracion->id)
            ->exists();

        if ($duplicado) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['semestre' => 'Ya existe una duración para este semestre.']);
        }

        $duracion->update($request->only('semestre', 'fecha_inicio', 'fecha_fin'));

        Session::flash('flash_message', 'Duración actualizada correctamente.');

        return redirect()->route('duraciones.index');
    }

    public function destroy($id)
    {
        $duracion = Duracion::findOrFail($id);

        if ($duracion->silabos()->exists()) {
            Session::flash('flash_error', 'No se puede eliminar: hay sílabos asociados a esta duración.');

            return redirect()->route('duraciones.index');
        }

        $duracion->delete();

        Session::flash('flash_message', 'Duración eliminada correctamente.');

        return redirect()->route('duraciones.index');
    }
}
