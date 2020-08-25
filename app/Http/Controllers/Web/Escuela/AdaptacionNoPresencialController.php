<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Departamento;
use App\DepartamentoAcademico;
use App\Escuela;
use Illuminate\Http\Request;
use DB;
use PDF;
use Excel;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class AdaptacionNoPresencialController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function index(Escuela $escuela, Request $request)
    {
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $curricula = $escuela->curriculas()->where('Vigente', 1)->firstOrFail();
        $curriculas = $escuela->curriculas()->orderBy('Vigente', 'desc')->orderBy('Curricula')->get();
        $this->authorizeForUser(user(), 'manage', $escuela);
        return view('app.escuela.adaptacion_no_presencial.index', compact('escuela', 'curricula', 'escuelas', 'curriculas'));
    }

    public function show(Escuela $escuela, $curricula, Request $request)
    {
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_adaptacion_no_presencial ?,?', [$escuela->id, $curricula]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $this->authorizeForUser(user(), 'manage', $escuela);

        if($request->has('excel')){
            return  Excel::create('Alcances de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula, function($excel) use ($escuela, $cursos, $curricula){
                $excel->sheet('Datos', function($sheet) use ($escuela, $cursos, $curricula) {
                    $sheet->loadView('app.escuela.adaptacion_no_presencial.excel', compact('escuela', 'curricula', 'cursos'));
                });
            })->export('xlsx');
        }

        return PDF::loadView('app.escuela.adaptacion_no_presencial.print', compact('escuela', 'curricula', 'cursos'))
            ->setOrientation('landscape')
            ->stream('Alcances de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula . '.pdf');
    }

    public function departamento($departamento, $curricula, Request $request)
    {
      //  $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();

        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_adaptacion_no_presencial ?', [$departamento->id]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

      //  $this->authorizeForUser(user(), 'manage', $escuela);

        if($request->has('excel')){
            return  Excel::create('Alcances de la adaptación de la educación NO presencial - ' . $departamento->nombre . ' - Currícula ' . $curricula, function($excel) use ($departamento, $cursos, $curricula){
                $excel->sheet('Datos', function($sheet) use ($departamento, $cursos, $curricula) {
                    $sheet->loadView('app.departamento.adaptacion_no_presencial.excel', compact('departamento', 'curricula', 'cursos'));
                });
            })->export('xlsx');
        }

        return PDF::loadView('app.departamento.adaptacion_no_presencial.print', compact('departamento', 'curricula', 'cursos'))
            ->setOrientation('landscape')
            ->stream('Alcances de la adaptación de la educación NO presencial - ' . $departamento->nombre . ' - Currícula ' . $curricula . '.pdf');
    }

}
