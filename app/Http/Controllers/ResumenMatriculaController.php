<?php

namespace App\Http\Controllers;

use App\Curricula;
use App\Curso;
use App\Proyeccion;
use App\DetallePreMatricula;
use App\Escuela;
use App\Rendimiento;
use PDF;
use App;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;

class ResumenMatriculaController extends Controller
{
    public function proyeccion(Escuela $escuela, Request $request)
    {

        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::vigente($escuela)->Curricula;
        $print = $request->has('print') ? $request->get('print') : false;
        $cursos = Curso::where('Escuela', $escuela->getId())->where('Curricula', $curricula)->get();

        $rendimientos = Rendimiento::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))->where('Escuela', $escuela->getId())->where('Curricula', $curricula)->where('Semestre', config('settings')->semestre)
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();

        $prematriculas = DetallePreMatricula::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))
            ->where('Escuela', $escuela->getId())->where('Curricula', $curricula)->where('Semestre', config('settings')->semestre)
            ->where('seleccionado', 1)
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();
        $proyeccion = Proyeccion::where('escuela_id', $escuela->id)->where('semestre', config('settings')->semestre)->where('curricula', $curricula)->get();

        $cursos->transform(function ($curso) use ($rendimientos, $prematriculas, $proyeccion) {
            $curso->valor = $curso->ciclo->Valor;
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->Mascara = utf8_encode($curso->Mascara);
            $curso->PreMatriculados = $rendimientos->whereLoose('Curso', $curso->Curso)->first() ? $rendimientos->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            $curso->prePreMatriculados = $prematriculas->whereLoose('Curso', $curso->Curso)->first() ? $prematriculas->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            $curso->proyeccion = $proyeccion->whereLoose('curso', $curso->Curso)->first() ? $proyeccion->whereLoose('curso', $curso->Curso)->first()->alumnos : 0;
            return $curso;
        });

        $cursos->sortBy('valor');


        if (user()->nivel == 2) {
            $escuelas = Escuela::all();
        } else {
            $escuelas = user()->escuelas;
        }

        $curriculas = Curricula::where('escuela', $escuela->getId())->get();

        if ($print) {
            return view('pages.director_escuela.resumen_PreMatricula.create',
                compact('escuela', 'cursos', 'ciclos', 'curriculas', 'curricula', 'escuelas'));
        }
        return view('pages.director_escuela.resumen_PreMatricula.create',
            compact('escuela', 'cursos', 'ciclos', 'curriculas', 'curricula', 'escuelas'));
    }


    public function comparacion(Escuela $escuela, Request $request)
    {

        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::antigua($escuela)->Curricula;
        $print = $request->has('print') ? $request->get('print') : false;
        $curricula_nueva = Curricula::vigente($escuela)->Curricula;
        $cursos = Curso::where('Escuela', $escuela->getId())->where('Curricula', $curricula)->get();

        $rendimientos = Rendimiento::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))->where('Escuela', $escuela->getId())
            ->where('Curricula', $curricula)
            ->where('Semestre', '2016-1')
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();

        $prematriculas = DetallePreMatricula::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))
            ->where('Escuela', $escuela->getId())->where('Curricula', $curricula)
            ->where('Semestre', '2016-1')
            ->where('seleccionado', 1)
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();
        $proyeccion = Rendimiento::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))->where('Escuela', $escuela->getId())
            ->where('Curricula', $curricula_nueva)
            ->where('Semestre', '2016-2')
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();

        $cursos->transform(function ($curso) use ($rendimientos, $prematriculas, $proyeccion) {
            $curso->valor = $curso->ciclo->Valor;
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->Mascara = utf8_encode($curso->Mascara);
            $curso->matriculados = $rendimientos->whereLoose('Curso', $curso->Curso)->first() ? $rendimientos->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            $curso->prematriculados = $prematriculas->whereLoose('Curso', $curso->Curso)->first() ? $prematriculas->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            $curso->proyeccion = $proyeccion->whereLoose('Curso', $curso->Curso)->first() ? $proyeccion->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            return $curso;
        });

        $cursos->sortBy('valor');


        if (user()->nivel == 2) {
            $escuelas = Escuela::all();
        } else {
            $escuelas = user()->escuelas;
        }

        $curriculas = Curricula::where('escuela', $escuela->getId())->get();

        if ($print) {
            $semestre = config('settings')->semestre;
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setOption('enable-javascript', true);
            $pdf->setOption('javascript-delay', 1000);
            $pdf->setOption('no-stop-slow-scripts', true);

            $pdf->loadView('pages.director_escuela.resumen_matricula.show',
                compact('escuela', 'cursos', 'ciclos', 'curriculas', 'curricula', 'escuelas', 'semestre'));
            $filename = 'Comparación de resultados de matrícula - ' . $escuela->nombre . '.pdf';

           // return $pdf->stream($filename);

            return view('pages.director_escuela.resumen_matricula.show',
                compact('escuela', 'cursos', 'ciclos', 'curriculas', 'curricula', 'escuelas', 'semestre'));
        }
        return view('pages.director_escuela.resumen_matricula.create',
            compact('escuela', 'cursos', 'ciclos', 'curriculas', 'curricula', 'escuelas'));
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
