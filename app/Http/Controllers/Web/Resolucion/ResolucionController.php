<?php

namespace App\Http\Controllers\Web\Resolucion;

use App\Models\Maestros\Semestre;
use App\Resolucion;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ResolucionController extends Controller
{
    use AsignaVariables;

    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $resoluciones = user()->resoluciones()->where('semestre', $semestre)->get();
        $semestres = Semestre::select('Semestre')->orderBy('Semestre', 'Desc')->get();
        return view('app.resolucion.index', compact('resoluciones', 'semestre', 'semestres'));
    }

    public function create()
    {
        return view('app.resolucion.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'resolucion.motivo' => 'required',
            'resolucion.fecha_resolucion' => 'required',
            'resolucion.numero_resolucion' => 'required',
            'resolucion.alumnos' => 'required'
        ]);

        $datos = $request->get('resolucion');
        $datos['alumnos'] = json_encode($datos['alumno']);
        $datos['semestre'] = config('settings.semestre');
        unset($datos['alumno']);
        user()->resoluciones()->create($datos);
    }

    public function destroy(Resolucion $resolucion, Request $request)
    {
        $resolucion->delete();
        return back();
    }
}
