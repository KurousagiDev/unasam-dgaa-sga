<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Escuela;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;

class EscuelaAlumnoController extends Controller
{


    public function passwordIndex(Escuela $escuela)
    {

        if (!user()->escuelas->contains('id', $escuela->id)) {
            abort(403);
        }
        $alumnos = Alumno::select('alumno', 'NombreCompleto', 'password')
            ->where("Escuela", "=", $escuela->getId())->where("Activo", "1")
            ->get();

        $escuelas = user()->escuelas;
        return view('pages.escuela.alumno.password.index', compact('alumnos', 'escuelas', 'escuela'));
    }

    public function matriculadosSinPago(Escuela $escuela)
    {

        if (!user()->escuelas->contains('id', $escuela->id)) {
            abort(403);
        }
        $alumnos = DB::connection('sqlsrv')->select('EXEC Matricula_SinPago ?,?', [config('settings')->semestre, $escuela->getId()]);

        $escuelas = user()->escuelas;
        return view('pages.escuela.matricula.sinPago', compact('alumnos', 'escuelas', 'escuela'));
    }
}
