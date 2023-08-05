<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Escuela;
use App\Models\Maestros\Ambiente;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class HorarioController extends Controller
{


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);

        $escuelas = Escuela::get();

        $escuelas->map(function ($q) {
            return $q->curriculas_activas;
        });

        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $ambientes = Ambiente::all();
        $docentes = $departamento->trabajadores;
        $escuela_id = $escuelas->first()->id;
        $curricula_id = $escuelas->first()->curriculas_activas->count() > 0 ? $escuelas->first()->curriculas_activas->first()->Curricula : '0';
        return view('app.departamento.horario.index', compact('escuelas', 'departamento', 'semestres', 'ambientes', 'docentes', 'escuela_id', 'curricula_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param Trabajador $trabajador
     * @return \Illumshow.blade.phpinate\Http\Response
     * @internal param int $id
     */
    public function show($departamento, $semestre, Request $request)
    {
        $filtro = $request->get('filtro');
        if ($request->has('con_carga')) {
            $departamento = DepartamentoAcademico::findOrFail($departamento);
            $sede = '01';
            $docentes = collect(DB::connection('sqlsrv')
                ->select('EXEC kw_departamento_docentes_con_carga ?,?,?,?', [$sede, $departamento->id, $semestre, $filtro]));

            $docentes->map(function ($docente) use ($semestre, $filtro) {
                $cargas = collect(DB::connection('sqlsrv')->select('kw_reporte_carga_siga ?,?,?,?,?,?,?', array(
                    '01', $docente->departamento_academico,
                    $semestre, 'C', $docente->codigo, 'NO', $filtro
                )))->groupBy('codigo_agrupacion');
                $cabecera = collect(DB::connection('sqlsrv')->select("kw_departamento_horario_cabecera ?,?", array($docente->codigo, $semestre)));

                $cargas_codificadas = collect();
                $cargas->each(function ($carga, $key) use ($cabecera, $cargas_codificadas) {
                    $color = $cabecera->whereLoose('codigo_agrupacion', $key)->first();
                    $cargas_codificadas->push((object)[
                        'cursos' => $carga,
                        'color' => $color ? $color->color : '0',
                        'codigo_color' => $color ? $color->codigo : '#FFFFFF'
                    ]);
                });

                $cuerpo = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($docente->codigo, $semestre));
                $docente->cabecera = $cabecera;
                $docente->horarios = $cuerpo;
                $docente->cargas = $cargas_codificadas;
                return $docente;
            });

            if ($request->has('pdf')) {
                return PDF::loadView('app.departamento.horario.print_con_carga', compact('docentes', 'departamento', 'semestre'))
                    ->stream('Carga académica - ' . $departamento->nombre . ' - ' . $semestre . '.pdf');
            }
            return view('app.departamento.horario.show_con_carga', compact('docentes', 'departamento', 'semestre'));
        }
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $sede = '01';

        $docentes = collect(DB::connection('sqlsrv')->select('EXEC kw_departamento_docentes_con_carga ?,?,?,?', [$sede, $departamento->id, $semestre, $filtro]));

        $docentes->map(function ($docente) use ($semestre) {
            $cabecera = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetCabecera ?,?", array($docente->codigo, $semestre));
            $cuerpo = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($docente->codigo, $semestre));
            $docente->cabecera = $cabecera;
            $docente->horarios = $cuerpo;
            return $docente;
        });

        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.horario.print', compact('docentes', 'departamento', 'semestre', 'filtro'))
                ->stream('Carga académica - ' . $departamento->nombre . ' - ' . $semestre . '.pdf');
        }
        return view('app.departamento.horario.show', compact('docentes', 'departamento', 'semestre', 'filtro'));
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
     *' '=>* @param  \Illuminate\Http\Request $request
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
