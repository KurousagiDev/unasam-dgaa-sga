<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\Escuela;
use App\Semestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AsistenciaController extends Controller
{
    use AsignaVariables;
    public function index(){

        return view('app.escuela.asistencia.index');
    }

    public function show(Request $request, Escuela $escuela, Semestre $semestre){

        $cursos=CursoProgramado::select('Escuela','Curricula','Curso','Seccion','TrabajadorTeoria','Semestre')->where('Escuela',$escuela->escuela_id)->where('Semestre',$semestre->Semestre)->get();

        $cursos->map(function ($curso){
            $curso->datoscurso=$curso->datoscurso()->select('Curso','Nombre','Escuela','Curricula')->first();
            $curso->datoscurso->Nombre=utf8_encode($curso->datoscurso->Nombre);
            $curso->trabajador=$curso->trabajador()->select('NombreCompleto')->first();
            if($curso->trabajador){
            $curso->trabajador->NombreCompleto=utf8_encode($curso->trabajador->NombreCompleto);
            }
            return $curso;
        });

        return $cursos;


    }
}
