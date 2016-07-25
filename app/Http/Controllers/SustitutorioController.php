<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\Nota;
use App\Rendimiento;
use App\Alumno;
use App\Sustitutorio;
use Illuminate\Http\Request;

use App\Http\Requests;

class SustitutorioController extends Controller
{
    public function edit($curso)
    {
        $curso = CursoProgramado::findOrFail($curso);

        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');
        $formulas = $curso->formulas->whereLoose('tipo', '1')->whereLoose('variable_id', '!=', '0');
        $alumnos = Alumno::whereIn('Alumno', $alumnos)->orderBy('NombreCompleto')->get();
        //$alumnos = Sustitorio::where('curso', $curso->CursoProgramado)->get();

        foreach ($alumnos as $alumno) {
            $alumno->NombreCompleto = utf8_encode($alumno->NombreCompleto);
            $alumno->Direccion = utf8_encode($alumno->Direccion);
            $notas = Nota::where('alumno', $alumno->alumno)->whereIn('formula_id', $curso->formulas->lists('id'))->get();
            $sustiturio = Sustitutorio::whereIn('nota_id', $notas->lists('id'))->first();
            if ($sustiturio) {
                $alumno->aplazado = $sustiturio->aplazado;
                $alumno->sustitutorio = $sustiturio->sustitutorio;
                $alumno->variable = $sustiturio->nota->formula->id;
                $alumno->id = $sustiturio->id;
            }
        }
        return view('pages.nota.sustitorio', compact('curso', 'alumnos', 'formulas'));
    }

    public function update(Request $request, $curso)
    {
        $curso = CursoProgramado::findOrFail($curso);

        foreach ($request->get('alumnos') as $alumno) {
            $nota = Nota::where('formula_id', $alumno['variable'])->where('alumno', $alumno['alumno'])->first();
            if ($nota) {
                Sustitutorio::updateOrCreate(['id' => isset($alumno['id']) ? $alumno['id'] : 0], [
                    'aplazado' => isset($alumno['aplazado']) ? ($alumno['aplazado'] == '' ? 21 : $alumno['aplazado']) : 21,
                    'sustitutorio' => isset($alumno['sustitutorio']) ? ($alumno['sustitutorio'] == '' ? 21 : $alumno['sustitutorio']) : 21,
                    'nota_id' => $nota->id
                ]);
            }
        }
    }
}
