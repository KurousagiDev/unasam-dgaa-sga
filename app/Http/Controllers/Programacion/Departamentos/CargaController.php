<?php

namespace App\Http\Controllers\Programacion\Departamentos;

use App\Curso;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
use League\Flysystem\Exception;
use PDF;
use App\DepartamentoAcademico;
use App\PropuestaPreCarga;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        if (!user()->departamentos->contains('id', $departamento->id)) {
            return back();
        }
        $semestre = Semestre::find('2017-1');
        $docentes = collect(DB::connection('sqlsrv')->select('kw_carga_lista_docentes ?,?,?', array('01', $departamento->id, $semestre->Semestre)));

        $docentes->map(function ($trabajador) use ($semestre) {
            $trabajador->carga = collect(DB::connection('sqlsrv')->select('kw_carga_docente ?,?,?,?,?,?', [
                '01', $trabajador->departamento, $semestre->Semestre, 'C', $trabajador->trabajador, 'N'
            ]));

            return $trabajador;
        });
        if ($request->has('pdf')) {
            return PDF::loadView('app.nivelacion.departamentos.carga.index_pdf', compact('docentes', 'departamento'))->stream();
        }

        return view('app.nivelacion.departamentos.carga.index', compact('docentes'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @param $departamento
     * @return \Illuminate\Http\Response
     * @internal param DepartamentoAcademico $departamentoAcademico
     */
    public function create($departamento, Request $request)
    {

        $departamento = DepartamentoAcademico::findOrFail($departamento);


        if (!user()->departamentos->contains('id', $departamento->id)) {
            return back();
        }
        // dd($departamento);


        if ($request->has('ajax')) {
            if ($request->get('ajax') == 'docentes') {

                $docentes = $departamento->trabajadores()->select('Trabajador', 'NombreCompleto')->get();

                if (user()->administrador()) {
                    $docentes = Trabajador::select('Trabajador', 'NombreCompleto')->get();
                }
                $docentes->map(function ($docente) {
                    return $docente->NombreCompleto = utf8_encode($docente->NombreCompleto);
                });
                return response([
                    'docentes' => $docentes
                ], 200);
            }
            if ($request->get('ajax') == 'cursos') {

                $cursos = Curso::activos()->select('Curso.DepartamentoAcademico', 'Curso.Nombre', 'Curso.Curso', 'Curso.Ciclo',
                    'Curso.Escuela', 'Curso.Curricula', 'Curso.HorasTeoria', 'Curso.HorasPractica', 'Curso.NumeroCreditos')
                    ->where('antiguo', 0)
                    ->where('Curso.Ciclo', '!=', 'II')
                    ->where('DepartamentoAcademico', $departamento->id)->get();
                //dd($cursos);
                $cursos->map(function ($curso) {
                    $curso->Nombre = $curso->Nombre;
                    $curso->escuela;

                    $curso->docentes = PropuestaPreCarga::where('escuela_id', $curso->escuela->id)->where('curricula', $curso->Curricula)
                        ->where('curso', $curso->Curso)->get();

                    if ($curso->docentes->count() > 0) {
                        //dd(isset($curso->docentes));
                        $curso->docentes->map(function ($docente) use ($curso) {
                            $curso_teoria = CursoProgramado::where('Semestre', '2017-1')->where('Curso', $curso->Curso)
                                ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                                ->where('TrabajadorTeoria', $docente->trabajador_id)->first();
                            $curso_practica = CursoProgramadoGrupo::where('Semestre', '2017-1')->where('Curso', $curso->Curso)
                                ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                                ->where('Trabajador', $docente->trabajador_id)->first();

                            $docente->nombre = utf8_encode($docente->trabajador()->first()->NombreCompleto);
                            $docente->teoria_confirmada = !is_null($curso_teoria);
                            $docente->practica_confirmada = !is_null($curso_practica);
                            $docente->seccion = $curso_teoria ? $curso_teoria->Seccion : 0;
                            $docente->grupo = $curso_practica ? $curso_practica->Grupo : 0;
                            $docente->agregado = false;
                            return $docente;
                        });
                    } else {
                        $curso->docentes = CursoProgramado::where('Semestre', '2017-1')->where('Curso', $curso->Curso)
                            ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                            ->get();
                        $curso->docentes->map(function ($docente) {
                            $curso_teoria = CursoProgramadoGrupo::where('Semestre', '2017-1')->where('Curso', $docente->Curso)
                                ->where('Escuela', $docente->Escuela)->where('Curricula', $docente->Curricula)
                                ->where('Trabajador', $docente->TrabajadorTeoria)->first();
                            $docente->curso = $docente->Curso;
                            $docente->curricula = $docente->Curricula;
                            $docente->escuela_id = $docente->Escuela;
                            $docente->nombre = utf8_encode($docente->Nombredocente);
                            $docente->practica = $curso_teoria ? 1 : 0;
                            $docente->practica_confirmada = $curso_teoria ? true : false;
                            $docente->grupo = $curso_teoria ? $curso_teoria->Grupo : 1;
                            $docente->semestre = "2017-1";
                            $docente->seccion = $docente->Seccion;
                            $docente->teoria = "1";
                            $docente->teoria_confirmada = true;
                            $docente->trabajador_id = $docente->TrabajadorTeoria;
                            $docente->agregado = false;
                        });
                    }
                    return $curso;
                });
                return response([
                    'cursos' => $cursos
                ], 200);
            }
        }

        $escuelas = Escuela::select('nombre', 'abreviatura')->where('activo', 1)->get();
        return view('app.nivelacion.departamentos.carga.create', compact('escuelas', 'departamento'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store($departamento, Request $request)
    {
        return;
        DB::connection('sqlsrv')->delete('EXEC kw_eliminar_carga_departamento ?,?', [
            '2017-1', $departamento
        ]);
        $exceptions = collect();
        foreach ($request->get('cursos') as $curso) {

            if ($curso['docentes']) {
                $teorias = 1;
                $practicas = 1;
                foreach ($curso['docentes'] as $docente) {
                    try {
                        if ($docente['teoria_confirmada']) {
                            $curso = CursoProgramado::where('Escuela', sprintf('%02d', $docente['escuela_id']))->where('Curricula', $docente['curricula'])
                                ->where('Curso', $docente['curso'])->where('Seccion', $docente['seccion'])->where('Semestre', '2017-1')
                                ->first();
                            if ($curso) {
                                $curso->update([
                                    'Trabajador' => $docente['trabajador_id'],
                                    'TrabajadorTeoria' => $docente['trabajador_id'],
                                    'Nombredocente' => $docente['nombre'],
                                ]);
                            } else {
                                CursoProgramado::create([
                                    'Escuela' => sprintf('%02d', $docente['escuela_id']),
                                    'Curricula' => $docente['curricula'],
                                    'Curso' => $docente['curso'],
                                    'Seccion' => $docente['seccion'] == 0 ? $teorias : $docente['seccion'],
                                    'Semestre' => '2017-1',
                                    'Trabajador' => $docente['trabajador_id'],
                                    'TrabajadorTeoria' => $docente['trabajador_id'],
                                    'Nombredocente' => $docente['nombre'],
                                    'tipo' => 'N'
                                ]);
                                $teorias++;
                            }
                        }
                        if ($docente['practica_confirmada']) {
                            $curso = CursoProgramadoGrupo::where('Escuela', sprintf('%02d', $docente['escuela_id']))->where('Curricula', $docente['curricula'])
                                ->where('Curso', $docente['curso'])->where('Seccion', $docente['seccion'])
                                ->where('Grupo', $docente['grupo'])->where('Semestre', '2017-1')
                                ->first();
                            if ($curso) {
                                $curso->update([
                                    'Trabajador' => $docente['trabajador_id'],
                                ]);
                            } else {
                                CursoProgramadoGrupo::create([
                                    'Sede' => '01',
                                    'Escuela' => sprintf('%02d', $docente['escuela_id']),
                                    'Curricula' => $docente['curricula'],
                                    'Curso' => $docente['curso'],
                                    'Seccion' => $docente['seccion'] == 0 ? $teorias : $docente['seccion'],
                                    'Grupo' => $docente['grupo'] == 0 ? $practicas : $docente['grupo'],
                                    'Semestre' => '2017-1',
                                    'Trabajador' => $docente['trabajador_id']
                                ]);
                                $practicas++;
                            }
                        }
                    } catch (Exception $e) {
                        $exceptions->push($e);
                    }
                }
            }

        }

        return $exceptions;
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
