<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Ficha;
use App\Http\Traits\Bienestar\CalculaFichaSocioeconomica;
use App\Traits\AsignaVariables;
use DB;
use App\Modalidad;
use Illuminate\Http\Request;

use App\Http\Requests;

class FichaSocioeconomicaController extends Controller
{
    use CalculaFichaSocioeconomica;
    use AsignaVariables;

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('bienestar');
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        if ($request->ajax()) {
            $fichas = Ficha::with(['alumno' => function($q){
                return $q->select('NombreCompleto','alumno','id');
            }])->where('semestre', $semestre)->get();

            $fichas->map(function($ficha){
                return $ficha->alumno->NombreCompleto = $ficha->alumno?$ficha->alumno->NombreCompleto:'--';
            });
            return response([
                'fichas' =>  $fichas
            ], 200);
        }
        $fichas = Ficha::where('semestre', $semestre)->take(1);
/*
        $fichas->map(function ($ficha) {
            $resumen = [
                'procedencia' => $this->puntajeProcedencia($ficha),
                'carga' => $this->puntajeCargaFamiliar($ficha),
                'orfandad' => $this->puntajeOrfandad($ficha),
                'economica' => $this->puntajeSituacionEconomica($ficha),
                'dependencia' => $this->puntajeDependenciaEconomica($ficha),
                'pension' => $this->puntajePension($ficha),
                'vivienda' => $this->puntajeVivienda($ficha),
            ];
            $clase = '?';
            $total = '--';
            $alumno = Alumno::find($ficha->alumno_id);
            if ($alumno) {
                if ($alumno->esCachimbo()) {
                    $clase = $this->obtenerClase(array_sum(array_flatten($resumen)), $alumno);
                    $total = array_sum(array_flatten($resumen));
                } else {
                    $semestreAnterior = DB::connection('sqlsrv')->select("SELECT DISTINCT TOP 1 Semestre
FROM Rendimiento WHERE Semestre < ? AND Alumno = ? AND Curricula = ? AND Escuela = ? ORDER BY Semestre DESC",
                        [config('settings')->semestre, $alumno->getId(), $alumno->Curricula, $alumno->Escuela]);

                    $semestreAnterior = isset($semestreAnterior[0]->Semestre) ? $semestreAnterior[0]->Semestre : config('settings')->semestre;

                    $creditosMatriculados = DB::connection('sqlsrv')->select("SELECT SUM(C.Numerocreditos) AS 'suma'
FROM Rendimiento R INNER JOIN Curso C ON R.Curso = C.Curso AND R.Escuela = C.Escuela AND R.Curricula = C.Curricula
WHERE R.Semestre = ? AND R.Alumno = ?
AND R.Escuela = ? AND R.Curricula = ? AND R.Promedio >= ?", [config('settings')->semestre, $alumno->getId(), $alumno->Escuela, $alumno->Curricula, 0]);

                    $creditosAprobadosAnterior = DB::connection('sqlsrv')->select("SELECT SUM(C.Numerocreditos) AS 'suma'
FROM Rendimiento R INNER JOIN Curso C ON R.Curso = C.Curso AND R.Escuela = C.Escuela AND R.Curricula = C.Curricula
WHERE R.Semestre = ? AND R.Alumno = ?
AND R.Escuela = ? AND R.Curricula = ? AND R.Promedio >= ?", [$semestreAnterior, $alumno->getId(), $alumno->Escuela, $alumno->Curricula, 11]);

                    $matriculados1 = isset($creditosMatriculados[0]->suma) ? $creditosMatriculados[0]->suma : 0;
                    $aprobados1 = isset($creditosAprobadosAnterior[0]->suma) ? $creditosAprobadosAnterior[0]->suma : 0;

                    $matriculados = $this->puntajeMatriculados($matriculados1);
                    $aprobados = $this->puntajeAprobados($aprobados1);
                    $clase = $this->obtenerClase(array_sum(array_flatten($resumen)) + $matriculados + $aprobados, $alumno);
                    $total = array_sum(array_flatten($resumen)) + $matriculados + $aprobados;
                }
            }
            $ficha->resumen = $resumen;
            $ficha->clase = $clase;
            $ficha->total = $total;
        });
        */
        return view('pages.ficha.admin_index')->withFichas($fichas);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno)
    {

        $modalidades = Modalidad::all();
        return view('pages.ficha.create', compact('modalidades', 'alumno'));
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
    public function show(Ficha $ficha)
    {
        return view('pages.ficha.show', compact('ficha'));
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
     * @param  Ficha $ficha
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Ficha $ficha)
    {
        $this->validate($request, [
            'estado' => 'in:Aprobado,Denegado'
        ]);

        if ($ficha->estado != 'Pendiente') {
            return response([
                'message' => 'La ficha no se puede aprobar pues no esta en estado Pendiente'
            ], 403);
        }

        $ficha->update($request->all());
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

    public function aprobarFicha()
    {

    }
}
