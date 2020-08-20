<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Models\Sga\ConstanciaNoPresencial;
use Illuminate\Http\Request;
use DB;
use PDF;
use Excel;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class AnalisisNoPresencialController extends Controller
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
        $constancia = $escuela->constancias_no_presenciales()->first();
        return view('app.escuela.analisis_no_presencial.index', compact('escuela', 'curricula', 'escuelas', 'curriculas', 'constancia'));
    }
    public function show(Escuela $escuela, $curricula, Request $request)
    {

        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_analisis_no_presencial ?,?', [$escuela->id, $curricula]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $this->authorizeForUser(user(), 'manage', $escuela);

        if($request->has('excel')){
         return  Excel::create('Condiciones de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula, function($excel) use ($escuela, $cursos, $curricula){
                $excel->sheet('Datos', function($sheet) use ($escuela, $cursos, $curricula) {
                    $sheet->loadView('app.escuela.analisis_no_presencial.excel', compact('escuela', 'curricula', 'cursos'));
                });
            })->export('xlsx');
        }

        return PDF::loadView('app.escuela.analisis_no_presencial.print', compact('escuela', 'curricula', 'cursos'))
            ->setOrientation('landscape')
            ->stream('Condiciones de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula . '.pdf');
    }

    public function constancia(Escuela $escuela, Request $request)
    {
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $curricula = $escuela->curriculas()->where('Vigente', 1)->firstOrFail();
        $curriculas = $escuela->curriculas()->orderBy('Vigente', 'desc')->orderBy('Curricula')->get();
        $this->authorizeForUser(user(), 'manage', $escuela);
        return view('app.escuela.analisis_no_presencial.constancia', compact('escuela', 'curricula', 'escuelas', 'curriculas'));
    }

    public function subirConstancia(Escuela $escuela, Request $request)
    {
        $escuela->constancias_no_presenciales()->delete();
        $codigo = 'constancia' . $escuela->id;
        $escuela->constancias_no_presenciales()->create([
            'codigo' => $codigo
        ]);
        $request->file->move('res/constancias_no_presenciales', $codigo . '.pdf');
    }

}
