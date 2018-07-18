<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Alumno;
use App\Rendimiento;
use DB;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AlumnosController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $criterio = $this->asignarVariable('q', '', $request);

        $resultados = Alumno::select('alumno as codigo', 'NombreCompleto as nombres', 'Curricula as curricula', 'Activo as activo',
            'Escuela as escuela_id')
            ->whereIn('Escuela', user()->escuelas()->select('escuelas.escuela_id')->pluck('escuela_id')->toArray())
            ->where(function ($query) use ($criterio) {
                $query->where('alumno', 'LIKE', '%' . utf8_decode($criterio) . '%')
                    ->orWhere('NombreCompleto', 'LIKE', '%' . utf8_decode($criterio) . '%')
                    ->orWhere('Dni', 'LIKE', '%' . utf8_decode($criterio) . '%');
            })
            ->take(100)->get();

        $resultados->map(function ($resultado) {
            $resultado->nombres = utf8_encode($resultado->nombres);
            $resultado->codigo = utf8_encode($resultado->codigo);

            return $resultado;
        });
        return response([
            'alumnos' => $resultados
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $traslados = Rendimiento::where('Semestre', '>=', '2015-1')->having(DB::raw('COUNT(DISTINCT Escuela)'), '>', '1')            ->groupBy('Alumno')
            ->pluck('Alumno');
        $resultados = Alumno::select('alumno as codigo', 'NombreCompleto as nombres', 'Curricula as curricula', 'Activo as activo',
            'Escuela as escuela_id')
            ->whereIn('Alumno', $traslados)
            ->whereIn('Escuela', user()->escuelas()->select('escuelas.escuela_id')->pluck('escuela_id')->toArray())
            ->take(5)->get();

        $resultados->map(function ($resultado) {
            $resultado->nombres = utf8_encode($resultado->nombres);
            $resultado->codigo = utf8_encode($resultado->codigo);

            return $resultado;
        });
        return response([
            'alumnos' => $resultados
        ], 200);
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
