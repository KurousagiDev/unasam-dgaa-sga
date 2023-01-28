<?php

namespace App\Http\Controllers\web\Escuela;

use App\Models\Alumno\OrdenMerito;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use PhpParser\Node\Stmt\Return_;

class OrdenMeritoController extends Controller
{
    Use AsignaVariables;
    public function index($Escuela)
    {
        if(!user()->administrador()){
            abort(403, 'El proceso de emisión de constancias de rendimiento no está activo');
        }

        $resultados=OrdenMerito::select('id','alumno_id', 'escuela', 'ciclo_actual','ponderado', 'total_ciclos','orden_merito','sede')
            ->where('escuela_id', $Escuela)
            ->where('semestre', '2019-2')
            ->where('orden_merito', '!=', 'Debajo del medio superior')
            ->get();

        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($Escuela);
        return view('app.escuela.reportes.orden_merito', compact('resultados','escuelas','escuela'));
    }
}
