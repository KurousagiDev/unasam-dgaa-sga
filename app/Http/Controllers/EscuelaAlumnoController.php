<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Escuela;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class EscuelaAlumnoController extends Controller
{


    public function passwordIndex(Escuela $escuela)
    {
        $solo_matriculados = request()->has('matriculados') ? true : false;

        if (!user()->escuelas->contains('id', $escuela->id)) {
            abort(403);
        }
        $alumnos = Alumno::select('alumno', 'NombreCompleto', 'password', 'Activo')
            ->where("Escuela", "=", $escuela->getId())
            ->get();
        if ($solo_matriculados) {
            $alumnos = $alumnos->whereLoose("Activo", 1)->flatten();
        }

        $escuelas = user()->escuelas;
        return view('pages.escuela.alumno.password.index', compact('alumnos', 'escuelas', 'escuela'));
    }

    public function matriculadosSinPago(Request $request)
    {
        $validados = $request->has('validados') ? $request->get('validados') : false;
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();
        
        $semestre = $this->inicializarSemestre($request);

        $escuela = $request->has('escuela')?$request->get('escuela'):$escuelas->first()->id;
        $escuela = Escuela::findOrFail($escuela);
        if (!user()->escuelas->contains('id', $escuela->id)) {
            abort(403);
        }

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_reportes_alumnos_matricula_no_validada ?,?', [$semestre, $escuela->id]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        if ($validados) {
            $alumnos = $alumnos->whereLoose('validado', false)->values();
        }

        
        return view('pages.escuela.matricula.sinPago', compact('alumnos', 'escuelas', 'escuela', 'semestres', 'semestre', 'validados'));
    }
}
