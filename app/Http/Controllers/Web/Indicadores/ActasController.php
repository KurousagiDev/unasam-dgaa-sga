<?php

namespace App\Http\Controllers\Web\Indicadores;

use App\Acta;
use App\CursoProgramado;
use App\Formula;
use App\Models\Indicadores\ResumenActa;
use App\Models\Sga\Silabo;
use App\Semestre;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ActasController extends Controller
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
    public function show($semestre)
    {
        $cursoIds = CursoProgramado::where('Semestre', $semestre)->pluck('CursoProgramado');
        $cursosProgramados = $cursoIds->count();

        $actasTransferidas = $this->contarCursosDistintos(
            Acta::where('semestre', $semestre),
            'curso_programado_id',
            $cursoIds
        );
        $actasValidadas = $this->contarCursosDistintos(
            Acta::where('semestre', $semestre)->where('aprobado', 1),
            'curso_programado_id',
            $cursoIds
        );
        $formulas = $this->contarCursosDistintos(
            Formula::query(),
            'curso_programado_id',
            $cursoIds
        );
        $silabos = $this->contarCursosDistintos(
            Silabo::query(),
            'CursoProgramado',
            $cursoIds
        );

        $indicadores = (object)[
            'cursos_programados' => $cursosProgramados,
            'actas_validadas' => $actasValidadas,
            'actas_transferidas' => $actasTransferidas,
            'silabos' => $silabos,
            'formulas' => $formulas
        ];

        ResumenActa::create([
            'semestre' => $semestre,
            'avance' => round(100*$indicadores->actas_validadas / ($indicadores->cursos_programados>0?$indicadores->cursos_programados:1),2),
            'cursos_programados' => $indicadores->cursos_programados,
            'silabos' => $indicadores->silabos,
            'formulas' => $indicadores->formulas,
            'validados' => $indicadores->actas_validadas,
            'total' => $indicadores->actas_transferidas,
            'fecha' => Carbon::now()->toDateTimeString(),
            'usuario_type' => get_class(user()),
            'usuario_id' => user()->getId()
        ]);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();

        return view('app.indicadores.actas.show', compact('semestre', 'indicadores', 'semestres'));
    }

    /**
     * Cuenta cursos distintos del semestre que cumplen la consulta.
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @param  string $columna
     * @param  \Illuminate\Support\Collection $cursoIds
     * @return int
     */
    private function contarCursosDistintos($query, $columna, $cursoIds)
    {
        if ($cursoIds->isEmpty()) {
            return 0;
        }

        $total = 0;
        foreach ($cursoIds->chunk(1000) as $chunk) {
            $total += (int) (clone $query)
                ->whereIn($columna, $chunk->values()->all())
                ->select(DB::raw('COUNT(DISTINCT '.$columna.') as total'))
                ->first()
                ->total;
        }

        return $total;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($semestre)
    {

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

        if (user()->administrador()) {
            dd('AA');
            Acta::findOrFail($id)->delete();
        }
    }
}
