<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\Formula;
use App\Nota;
use App\Rendimiento;
use App\Alumno;
use App\Sustitutorio;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;

class SustitutorioController extends Controller
{
    public function notaFinal($curso)
    {

        if (!user()->administrador()){
            return response('No puede acceder', 403);
        }
    
        $curso = CursoProgramado::findOrFail($curso);
        $alumnos2 = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');
        $formulas2 = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');
        Nota::whereNotIn('alumno', $alumnos2)->whereIn('formula_id', $formulas2)->delete();
        /*
                if($curso->acta){
                    if($curso->acta->aprobado) {
                        return response(['No puede modificar esta acta'],403);
                    }
                }
        */
        $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();

        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');

        $alumnos = Alumno::select('Email', 'NombreCompleto', 'Direccion', 'id', 'alumno')->whereIn('Alumno', $alumnos)->orderBy('NombreCompleto')->get();

        $variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
        });


        $formulas = $curso->formulas->whereLoose('sustituible', '1');

        foreach ($alumnos as $alumno) {
            $alumno->Email = encode($alumno->Email);
            $alumno->NombreCompleto = encode($alumno->NombreCompleto);
            $alumno->Direccion = encode($alumno->Direccion);
            $notas_alumno = Nota::where('alumno', $alumno->alumno)->whereIn('formula_id', $curso->formulas->lists('id'))->get();
            $sustiturio = Sustitutorio::whereIn('nota_id', $notas_alumno->lists('id'))->orderBy('updated_at', 'DESC')->first();
            if ($sustiturio) {
                $alumno->aplazado = $sustiturio->aplazado;
                $alumno->sustitutorio = $sustiturio->sustitutorio;
                $alumno->variable = $sustiturio->nota->formula->id;
                $alumno->id = $sustiturio->id;
                $alumno->nota_id = $sustiturio->nota_id;
            }
            $alumno->notas = $this->getNotas($alumno, $variables, $notas_bd);
            //  dd(collect($alumno->notas['variables'])->whereLoose('variable', 'EP')->first()['valor']);
            //        $parcial = collect($alumno->notas['variables'])->whereLoose('variable', 'EP')->first();
            //       $final = collect($alumno->notas['variables'])->whereLoose('variable', 'EF')->first();
//            $alumno->parcial = $parcial ? $parcial['valor'] : '--';
            //     $alumno->final = $final ? $final['valor'] : '--';
            $alumno->sustituibles = collect([]);
            $alumno->notas_sustituir = $alumno->notas;
            foreach ($formulas as $formula) {
                $nota_sustituible = $formula->nota($alumno->alumno)->first() ? $formula->nota($alumno->alumno)->first() : collect([]);
                $nota_sustituible->descripcion = $formula->descripcion;
                $alumno->sustituibles->push($nota_sustituible);
            }
            //  dd($alumno);
        }


        return view('pages.nota.sustitutorio2', compact('curso', 'alumnos', 'formulas'));
    }

    public function edit($curso)
    {
        if (!user()->administrador()){
            return response('No puede acceder, sustiturios no están activos', 403);
        }
        $curso = CursoProgramado::findOrFail($curso);
        $curso->justificacion_no_presencial = encode($curso->justificacion_no_presencial);
        if ($curso->acta) {
            if ($curso->acta->aprobado) {
                return response(['No puede modificar esta acta'], 403);
            }
        }

        if (guard() == 'docente') {
            //  return;
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }

        if (Formula::where('curso_programado_id', $curso->CursoProgramado)->where('sustituible', 1)->count() == 0) {
            return redirect(route('variables.index', ['curso' => $curso->CursoProgramado]));
        }

        $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');
        Nota::whereIn('formula_id', $formulas)->where('valor', 21)->update([
            'valor' => '00'
        ]);
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();


        $alumnos_rendimientos = Rendimiento::select('Alumno','Rendimiento')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->get();

        $rendimientos_inhabilitados = collect(DB::connection('sqlsrv')->table('asistencia.alumnos_inhabilitados')
        ->whereIn('rendimiento_id', $alumnos_rendimientos->pluck('Rendimiento')->toArray())
        ->whereNull('deleted_at')->get());

        
        $alumnos = Alumno::select('Email', 'NombreCompleto', 'Direccion', 'id', 'alumno')
        ->whereIn('Alumno', $alumnos_rendimientos->pluck('Alumno')->toArray())->orderBy('NombreCompleto')->get();

         // Asigna el rendimiento a cada alumno
         $alumnos->map(function ($alumno) use ($alumnos_rendimientos) {
            $alumno->rendimiento_id = $alumnos_rendimientos->whereLoose('Alumno', $alumno->alumno)->first()->Rendimiento;
            return $alumno;
        });

        // Busca si el alumno tiene un rendimiento inhabilitado
        $alumnos->map(function ($alumno) use ($rendimientos_inhabilitados) {
            $alumno->inhabilitado = $rendimientos_inhabilitados->whereLoose('rendimiento_id', $alumno->rendimiento_id)->first()? true : false;
            return $alumno;
        });

        $variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
        });


        $formulas = $curso->formulas->whereLoose('sustituible', '1');

        foreach ($alumnos as $alumno) {
            $alumno->Email = encode($alumno->Email);
            $alumno->NombreCompleto = encode($alumno->NombreCompleto);
            $alumno->Direccion = encode($alumno->Direccion);
            $notas_alumno = Nota::where('alumno', $alumno->alumno)->whereIn('formula_id', $curso->formulas->lists('id'))->get();
            $sustiturio = Sustitutorio::whereIn('nota_id', $notas_alumno->lists('id'))->orderBy('updated_at', 'DESC')->first();
            if ($sustiturio) {
                $alumno->aplazado = $sustiturio->aplazado;
                $alumno->sustitutorio = $sustiturio->sustitutorio;
                $alumno->variable = $sustiturio->nota->formula->id;
                $alumno->id = $sustiturio->id;
                $alumno->nota_id = $sustiturio->nota_id;
            }
            $alumno->notas = $this->getNotas($alumno, $variables, $notas_bd);
            //  dd(collect($alumno->notas['variables'])->whereLoose('variable', 'EP')->first()['valor']);
            $parcial = collect($alumno->notas['variables'])->whereLoose('variable', 'EP')->first();
            $final = collect($alumno->notas['variables'])->whereLoose('variable', 'EF')->first();
            //  $alumno->parcial = $parcial ? $parcial['valor'] : '--';
            //    $alumno->final = $final ? $final['valor'] : '--';
            $alumno->sustituibles = collect([]);
            $alumno->notas_sustituir = $alumno->notas;
            foreach ($formulas as $formula) {
                $nota_sustituible = $formula->nota($alumno->alumno)->first() ? $formula->nota($alumno->alumno)->first() : collect([]);
                $nota_sustituible->descripcion = $formula->descripcion;
                $nota_sustituible->peso = $formula->peso;
                $alumno->sustituibles->push($nota_sustituible);
            }
            //  dd($alumno);
        }

        $datoscurso = $curso->datoscurso()->first();
        return view('pages.nota.sustitutorio', compact('curso', 'alumnos', 'formulas', 'datoscurso'));
    }

    public function update(Request $request, $curso)
    {
        // return;
        $curso = CursoProgramado::findOrFail($curso);
        if (!user()->administrador()){
            return response('No puede acceder, sustitutorio no está activo', 403);
        }
        if (guard() == 'docente') {
            //   return;
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }

        $formulas = Formula::withTrashed()->where('curso_programado_id', $curso->CursoProgramado)->where('sustituible', 1)->lists('id');
        $formulas2 = Formula::withTrashed()->where('curso_programado_id', $curso->CursoProgramado)->lists('id');
        $notas_bd = Nota::withTrashed()->whereIn('formula_id', $formulas2)->lists('id');
        Sustitutorio::whereIn('nota_id', $notas_bd)->delete();

        foreach ($request->get('alumnos') as $alumno) {
            if (isset($alumno['inhabilitado']) && $alumno['inhabilitado']) {
                continue;
            }

            $nota = Nota::where('formula_id', $alumno['variable'])->where('alumno', $alumno['alumno'])->first();
            if ($nota) {
                Sustitutorio::create([
                      'aplazado' => isset($alumno['aplazado']) ? ($alumno['aplazado'] == '' ? 21 : $alumno['aplazado']) : 21,
                   // 'aplazado' => 21,
                    'sustitutorio' => isset($alumno['sustitutorio']) ? ($alumno['sustitutorio'] == '' ? 21 : $alumno['sustitutorio']) : 21,
                    'nota_id' => isset($alumno['nota_id']) ? $alumno['nota_id'] : $alumno['sustituibles'][0]['id']
                ]);
            }
        }
    }

    /**
     * @param $alumnos
     * @param $variables
     * @param $notas_bd
     * @return array
     */
    public function getNotas($alumno, $variables, $notas_bd)
    {


        $nota = [];
        $nota['alumno'] = $alumno->alumno;
        $nota['variables'] = [];

        foreach ($variables as $key2 => $variable) {
            array_push($nota['variables'], $variable->toArray());
        }

        $notas = $nota;


        foreach ($nota['variables'] as $key2 => $variable) {

            if ($variable['tipo'] == 1) {
                $nota_bd = $notas_bd->whereLoose('formula_id', $variable['id'])->whereLoose('alumno', $nota['alumno'])->first();
                $notas['variables'][$key2]['valor'] = $nota_bd ? $nota_bd->valor : 21;
                $notas['variables'][$key2]['nota_id'] = $nota_bd ? $nota_bd->id : 0;
                $notas['variables'][$key2]['modificable'] = $nota_bd ? $nota_bd->modificable : 0;
            } else {
                foreach ($variable['detalles'] as $key3 => $detalle) {
                    $nota_bd = $notas_bd->whereLoose('formula_id', $detalle['id'])->whereLoose('alumno', $nota['alumno'])->first();
                    $notas['variables'][$key2]['detalles'][$key3]['valor'] = $nota_bd ? $nota_bd->valor : 21;
                    $notas['variables'][$key2]['detalles'][$key3]['nota_id'] = $nota_bd ? $nota_bd->id : 21;
                    $notas['variables'][$key2]['detalles'][$key3]['modificable'] = $nota_bd ? $nota_bd->modificable : 0;
                    $nota_bd = 0;
                }
            }
        }

        return $notas;
    }

}

