<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Alumno;
use App\Traits\AsignaVariables;
use DB;
use App\Http\Requests\Alumno\AlumnoRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CuadroMeritosController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno, Request $request)
    {
        $tipo_reporte = $this->asignarVariable('tipo_reporte', 1, $request);
        $ciclo = $this->asignarVariable('ciclo', 'I', $request);
        list($semestre, $sede) = $this->recolectarParametros($request);

        switch ($tipo_reporte) {
            case 1:
                $cuadro_meritos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?,?', [$sede, $alumno->Escuela, $semestre, 'g', 'i']);
                $titulo = 'General por semestre';
                break;
            case 2;
                $cuadro_meritos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?,?', [$sede, $alumno->Escuela, $semestre, 'C', $ciclo]);
                $titulo = 'General por semestre por ciclo';
                break;
            case 3;
                $cuadro_meritos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?', [$sede, $alumno->Escuela, $semestre, 'A']);
                $titulo = 'Acumulado';
                break;
            case 4;
                $cuadro_meritos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?,?', [$sede, $alumno->Escuela, $semestre, 'b', $ciclo]);
                $titulo = 'Acumulado por ciclo';
                break;
            default:
                $cuadro_meritos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?,?', [$sede, $alumno->Escuela, $semestre, 'g', 'i']);
                $titulo = 'General por semestre';
                break;
        }

        $cuadro_meritos = collect($cuadro_meritos);
        $posicion = $cuadro_meritos->whereLoose('alumno', $alumno->getid())->toArray();

        foreach ($posicion as $key => $item) {
            $posicion = $key;
            $datos = $item;
            break;
        }
        $total = $cuadro_meritos->count();
        $calificacion = 'No se encuentra el tercio o quinto superior';

        if ($posicion <= $total / 5) {
            $calificacion = 'Usted se encuentra en el QUINTO SUPERIOR, en el semestre: ' . $semestre . ', con el criterio: ' . $titulo;
        }
        if ($posicion <= $total / 3) {
            $calificacion = 'Usted se encuentra en el TERCIO SUPERIOR, en el semestre: ' . $semestre . ', con el criterio: ' . $titulo;
        }
        return response([
            'posicion' => $posicion,
            'datos' => $datos,
            'total' => $total,
            'calificacion' => $calificacion,
            'titulo' => $titulo,
            'semestre' => $semestre,
            'valido' => true
        ], 200);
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
