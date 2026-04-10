<?php

namespace App\Http\Controllers\Web\Trabajador;

use App\Cargo;
use App\Categoria;
use App\Condicion;
use App\Dedicacion;
use App\DepartamentoAcademico;
use App\Http\Controllers\Controller;
use App\Trabajador;
use Illuminate\Http\Request;

class ActualizacionDatosLaboralesController extends Controller
{
    public function index(Request $request)
    {
        $departamentoId = $request->get('departamento');

        $departamentos = DepartamentoAcademico::orderBy('nombre')->get();
        $cargos = Cargo::orderBy('Descripcion')->get();
        $condiciones = Condicion::orderBy('Descripcion')->get();
        $dedicaciones = Dedicacion::orderBy('Descripcion')->get();
        $categorias = Categoria::orderBy('Descripcion')->get();

        $trabajadores = null;
        if ($departamentoId) {
            $trabajadores = Trabajador::with(['cargo', 'condicion', 'dedicacion', 'categoria'])
                ->where('DepartamentoAcademico', $departamentoId)
                ->orderBy('NombreCompleto')
                ->paginate(25);
        }

        return view('app.trabajador.actualizacion_datos_laborales.index', compact(
            'departamentos',
            'departamentoId',
            'trabajadores',
            'cargos',
            'condiciones',
            'dedicaciones',
            'categorias'
        ));
    }

    public function update(Request $request, $trabajador)
    {
        $docente = Trabajador::findOrFail($trabajador);
        $departamentoId = $request->get('departamento');

        if ($departamentoId && (string) $docente->DepartamentoAcademico !== (string) $departamentoId) {
            abort(403, 'El trabajador no pertenece al departamento seleccionado.');
        }

        $cargo = $this->normalizeValue($request->get('CargoAdministrativo'));
        $condicion = $this->normalizeValue($request->get('Condicion'));
        $dedicacion = $this->normalizeValue($request->get('Dedicacion'));
        $categoria = $this->normalizeValue($request->get('Categoria'));

        $this->validateOption($cargo, Cargo::class, 'CargoAdministrativo', 'Cargo administrativo');
        $this->validateOption($condicion, Condicion::class, 'Condicion', 'Condición');
        $this->validateOption($dedicacion, Dedicacion::class, 'Dedicacion', 'Dedicación');
        $this->validateOption($categoria, Categoria::class, 'Categoria', 'Categoría');

        $docente->CargoAdministrativo = $cargo;
        $docente->Condicion = $condicion;
        $docente->Dedicacion = $dedicacion;
        $docente->Categoria = $categoria;
        $docente->save();

        return redirect()
            ->route('trabajador.actualizacion-datos-laborales.index', ['departamento' => $departamentoId])
            ->with('success', 'Datos laborales actualizados para ' . $docente->NombreCompleto . '.');
    }

    private function normalizeValue($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return $value;
    }

    private function validateOption($value, $modelClass, $column, $fieldName)
    {
        if ($value === null) {
            return;
        }

        if (!$modelClass::where($column, $value)->exists()) {
            abort(422, $fieldName . ' inválido.');
        }
    }
}
