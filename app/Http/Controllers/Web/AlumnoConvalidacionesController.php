<?php

namespace App\Http\Controllers\Web;

use App\Escuela;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AlumnoConvalidacionesController extends Controller
{
    public function index()
    {
        $escuelas = user()->escuelas()
            ->select(['escuelas.escuela_id as codigo', 'escuelas.nombre'])
            ->orderBy('escuelas.nombre')
            ->get();

        $semestres = collect(DB::connection('sqlsrv')
            ->table('Semestre')
            ->select('Semestre')
            ->orderBy('orden', 'desc')
            ->take(8)
            ->get());

        return view('app.alumno.convalidaciones.index', compact('escuelas', 'semestres'));
    }
}
