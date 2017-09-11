<?php

namespace App\Http\Controllers\Nivelacion\Departamentos;

use App\Curso;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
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
        $semestre = Semestre::find('2017-0');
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
        //dd($departamento);


        if ($request->has('ajax')) {
            if ($request->get('ajax') == 'docentes') {
                $docentes = $departamento->trabajadores()->select('Trabajador', 'NombreCompleto')->get();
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
                    //->where('antiguo', 0)
                    //  ->where('Curso.Ciclo', '!=', 'II')
                    ->where('DepartamentoAcademico', $departamento->id)
                    ->orderBy('Curso.Nombre', 'ASC')
                    ->get();
                $cursos->map(function ($curso) {
                    $curso->Nombre = $curso->Nombre;
                    $curso->escuela;
                    $curso->secciones = CursoProgramado::where('Semestre', '2017-1')->where('Curso', $curso->Curso)
                        ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                        ->get();
                    $curso->secciones->map(function ($seccion) use ($curso) {
                        $grupos = CursoProgramadoGrupo::where('Semestre', '2017-1')->where('Curso', $curso->Curso)
                            ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                            ->where('Seccion', $seccion->Seccion)
                            ->get();
                        $grupos->map(function ($grupo) {
                            $trabajador = Trabajador::find($grupo->Trabajador);
                            //     dd($trabajador);
                            $grupo->Nombredocente = $trabajador ? utf8_encode($trabajador->NombreCompleto) : '---';
                            return $grupo;
                        });
                        $seccion->grupos = $grupos;
                        $seccion->nombre_docente = utf8_encode($seccion->Nombredocente);

                        return $seccion;
                    });
                    return $curso;
                });
                return response([
                    'cursos' => $cursos
                ], 200);
            }
        }

        $escuelas = Escuela::select('nombre', 'abreviatura')->where('activo', 1)->get();
        return view('app.nivelacion.departamentos.carga.create_nivelacion', compact('escuelas', 'departamento'));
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
            '2017-0', $departamento
        ]);
        foreach ($request->get('cursos') as $curso) {
            if ($curso['secciones']) {
                $teorias = 0;
                foreach ($curso['secciones'] as $seccion) {
                    $practicas = 0;
                    $teorias++;
                    CursoProgramado::create([
                        'Escuela' => sprintf('%02d', $seccion['Escuela']),
                        'Curricula' => $seccion['Curricula'],
                        'Curso' => $seccion['Curso'],
                        'Seccion' => $teorias,
                        'Semestre' => '2017-0',
                        'Trabajador' => $seccion['Trabajador'],
                        'TrabajadorTeoria' => $seccion['TrabajadorTeoria'],
                        'Nombredocente' => $seccion['Nombredocente'],
                        'tipo' => 'N'
                    ]);
                    foreach ($seccion['grupos'] as $grupo) {
                        $practicas++;
                        CursoProgramadoGrupo::create([
                            'Sede' => '01',
                            'Escuela' => sprintf('%02d', $grupo['Escuela']),
                            'Curricula' => $grupo['Curricula'],
                            'Curso' => $grupo['Curso'],
                            'Seccion' => $teorias,
                            'Grupo' => $practicas,
                            'Semestre' => '2017-0',
                            'Trabajador' => $grupo['Trabajador']
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public
    function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public
    function edit($id)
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
    public
    function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public
    function destroy($id)
    {
        //
    }
}
