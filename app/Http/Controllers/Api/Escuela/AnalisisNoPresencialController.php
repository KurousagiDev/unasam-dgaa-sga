<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Curso;
use App\Escuela;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AnalisisNoPresencialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!user()->puede_llenar_no_presenciales) {
            return response(['mensaje' => 'No está dentro de las fechas establecidas'], 403);
        }

        $cursos = $request->get('cursos');

        foreach ($cursos as $c) {
            $curso = Curso::where('id', $c['id'])->first();
            if ($curso) {
                $curso->analisis_no_presencial()->delete();
                $curso->analisis_no_presencial()->create([
                    'accesibilidad' => $c['accesibilidad'],
                    'adaptabilidad' => $c['adaptabilidad'],
                    'calidad' => $c['calidad'],
                    'disponibilidad' => $c['disponibilidad'],
                    'seguimiento' => $c['seguimiento'],
                    'pertinencia' => $c['pertinencia']
                ]);
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Escuela $escuela, $curricula)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_analisis_no_presencial ?,?', [$escuela->id, $curricula]);
        $cursos = $this->convierteConsultaAObjeto($cursos);
        return compact('cursos');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
