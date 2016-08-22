<?php

namespace App\Http\Controllers;

use App\Curricula;
use App\Curso;
use App\Proyeccion;
use App\DetallePreMatricula;
use App\Escuela;
use App\Rendimiento;
use Illuminate\Http\Request;

use App\Http\Requests;
use DB;

class ResumenMatriculaController extends Controller
{
    public function proyeccion(Escuela $escuela, Request $request)
    {

        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::vigente($escuela)->Curricula;
        $cursos = Curso::where('Escuela', $escuela->getId())->where('Curricula', $curricula)->get();

        $rendimientos = Rendimiento::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))->where('Escuela', $escuela->getId())->where('Curricula', $curricula)->where('Semestre', config('settings')->semestre)
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();

        $prePreMatriculas = DetallePreMatricula::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))
            ->where('Escuela', $escuela->getId())->where('Curricula', $curricula)->where('Semestre', config('settings')->semestre)
            ->where('seleccionado', 1)
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();
        $proyeccion = Proyeccion::where('escuela_id', $escuela->id)->where('semestre', config('settings')->semestre)->where('curricula', $curricula)->get();

        $cursos->transform(function ($curso) use ($rendimientos, $prePreMatriculas, $proyeccion) {
            $curso->valor = $curso->ciclo->Valor;
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->Mascara = utf8_encode($curso->Mascara);
            $curso->PreMatriculados = $rendimientos->whereLoose('Curso', $curso->Curso)->first() ? $rendimientos->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            $curso->prePreMatriculados = $prePreMatriculas->whereLoose('Curso', $curso->Curso)->first() ? $prePreMatriculas->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            $curso->proyeccion = $proyeccion->whereLoose('curso', $curso->Curso)->first() ? $proyeccion->whereLoose('curso', $curso->Curso)->first()->alumnos : 0;
            return $curso;
        });

        $cursos->sortBy('valor');


        if (user()->nivel == 2) {
            $escuelas = Escuela::all();
        }
        else {
            $escuelas = user()->escuelas;
        }

        $curriculas = Curricula::where('escuela', $escuela->getId())->get();
        return view('pages.director_escuela.resumen_PreMatricula.create',
            compact('escuela', 'cursos', 'ciclos', 'curriculas', 'curricula','escuelas'));
    }

    public function store(Escuela $escuela, Request $request)
    {
        Proyeccion::where('escuela_id', $escuela->id)->where('semestre', config('settings')->semestre)->delete();
        foreach ($request->get('cursos') as $curso) {
            Proyeccion::create([
                'curso' => $curso['Curso'],
                'curricula' => $curso['Curricula'],
                'escuela_id' => $curso['Escuela'],
                'semestre' => config('settings')->semestre,
                'alumnos' => $curso['proyeccion']
            ]);
        }
        return response(['message' => 'Guardado'], 200);
    }
}
