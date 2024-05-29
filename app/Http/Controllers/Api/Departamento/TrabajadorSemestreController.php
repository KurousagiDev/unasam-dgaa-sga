<?php

namespace App\Http\Controllers\Api\Departamento;

use DB;
use App\Semestre;

use App\Http\Requests;
use App\DepartamentoAcademico;


use App\Models\TrabajadorSemestre;
use App\Http\Controllers\Controller;
use App\Models\RequerimientoMateria;
use App\Http\Requests\DepartamentoRequest as Request;

class TrabajadorSemestreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(DepartamentoAcademico $departamento)
    {
        $semestre = $this->inicializarSemestreAdelantado();

        $docentes = DB::connection('sqlsrv')->select('EXEC sga.kw_departamentos_trabajador_semestre ?,?', [$departamento->id, $semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        
        return compact('docentes', 'semestre');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(DepartamentoAcademico $departamento, Request $request)
    {
       $trabajador_semestre = TrabajadorSemestre::create([
            'semestre_id' => $request->get('semestre_id'),
            'trabajador_id' => $request->get('trabajador_id')
        ]);

        return $trabajador_semestre;
    }

    public function destroy(DepartamentoAcademico $departamento, $id)
    {
        TrabajadorSemestre::where('id', $id)->delete();
    }
}
