<?php

namespace App\Http\Controllers\Api\Resolucion;

use App\Alumno;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests;

class ResolucionController extends Controller
{
    public function index()
    {
        $escuelas = user()->escuelas()->pluck('escuelas.escuela_id');
        $alumnos = Alumno::whereIn('Escuela', $escuelas)->select('id', 'NombreCompleto as nombre_completo', 'Activo as activo')->take(15)->get();
        $alumnos->map(function ($alumno) {
            return $alumno->nombre_completo = utf8_encode($alumno->nombre_completo);
        });

        return compact('alumnos');
    }
}
