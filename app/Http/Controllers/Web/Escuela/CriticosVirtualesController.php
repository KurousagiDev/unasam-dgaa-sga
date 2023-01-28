<?php

namespace App\Http\Controllers\Web\Escuela;

use DB;
use PDF;
use App\Escuela;
use App\Semestre;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CriticosVirtualesController extends Controller
{
    public function index(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'puedeRegistrarCriticosVirtuales', $escuela);

        $semestre = $this->inicializarSemestre($request);
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();

        if ($request->has('pdf')) {

            $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_criticos_virtuales_index ?,?', [
                $escuela->escuela_id, $semestre
            ]));
            $cursos = $this->convierteConsultaAObjeto($cursos);

            return PDF::loadView('app.escuela.critico_virtual.index_print',
                compact('escuela', 'semestre', 'cursos'))->setOrientation('landscape')
                ->stream('Cursos críticos - ' . $escuela->nombre . ' - ' . $semestre . '.pdf');
        }


        return view('app.escuela.critico_virtual.index', compact('escuela', 'semestre', 'escuelas', 'semestres'));
    }
}
