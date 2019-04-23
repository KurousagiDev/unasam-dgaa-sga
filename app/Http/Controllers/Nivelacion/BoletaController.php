<?php

namespace App\Http\Controllers\Nivelacion;

use App\Boleta;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class BoletaController extends Controller
{
    use AsignaVariables;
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
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        Boleta::where('semestre', $semestre)->where('alumno', $request->get('alumno'))->delete();

        if ($request->has('delete')) {
            return ['correcto'];
        }

        Boleta::create([
            'alumno' => $request->get('alumno'),
            'semestre' => $semestre,
            'numero' => $request->get('boleta_matricula')['numero'],
            'monto' => $request->get('boleta_matricula')['monto'],
            'tipo' => 'M',
        ]);

        if (count($request->get('boletas_creditos')) > 0) {
            foreach ($request->get('boletas_creditos') as $boleta) {
                Boleta::create([
                    'alumno' => $request->get('alumno'),
                    'semestre' => $semestre,
                    'numero' => $boleta['numero']?$boleta['numero']:'--',
                    'monto' => $boleta['monto']?$boleta['monto']:'--',
                    'tipo' => 'C',
                ]);
            }
        }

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
