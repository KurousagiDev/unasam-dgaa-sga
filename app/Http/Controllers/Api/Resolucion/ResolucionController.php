<?php

namespace App\Http\Controllers\Api\Resolucion;

use App\Alumno;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests;

class ResolucionController extends Controller
{
    public function index(Request $request)
    {
        $escuelas = user()->escuelas()->pluck('escuelas.escuela_id');
        $alumnos = Alumno::whereIn('Escuela', $escuelas)->select('alumno as id', 'NombreCompleto as nombre_completo', 'Activo as activo')->get();

        if ($request->has('escuela')) {
            $alumnos = Alumno::where('Escuela', sprintf('%02d', $request->get('escuela')))->select('alumno as id', 'NombreCompleto as nombre_completo', 'Activo as activo')->get();
        }

        $alumnos->map(function ($alumno) {
            return $alumno->nombre_completo = utf8_encode($alumno->nombre_completo);
        });

        return compact('alumnos');
    }
}
