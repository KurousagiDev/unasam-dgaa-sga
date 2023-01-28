<?php

namespace App\Http\Controllers\Web\Calidad\Procesos;

use App\Models\Calidad\Indicador;
use App\Models\Calidad\Proceso;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use Excel;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class IndicadoresController extends Controller
{
    use AsignaVariables;
    /**
     * Display a listing of the resource.
     *
     * @param Proceso $proceso
     * @return \Illuminate\Http\Response
     */
    public function index(Proceso $proceso)
    {
        $this->authorizeForUser(user(), 'edit', $proceso);

        return view('calidad.indicadores.index', compact('proceso'));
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param Proceso $proceso
     * @param Indicador $indicador
     * @return void
     */
    public function show(Proceso $proceso, Indicador $indicador)
    {
        $this->authorizeForUser(user(), 'show', $indicador);

        $valores = $indicador->obtenerValores();

        if($indicador->variables()->count() === 1){
            $this->exportSingle($proceso, $indicador, $valores);
        }
        else {
            $this->exportDouble($proceso, $indicador, $valores);
        }

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Proceso $proceso
     * @param Indicador $indicador
     * @return void
     */
    public function edit(Proceso $proceso, Indicador $indicador)
    {
        $this->authorizeForUser(user(), 'edit', $indicador);
        if($indicador->calculable){
            if(!$indicador->vista){
                return view('calidad.indicadores.edit_old', compact('proceso','indicador'));
            }
            return view("calidad.indicadores.edit.{$indicador->vista}", compact('proceso','indicador'));
        }
        return view('calidad.indicadores.edit', compact('proceso','indicador'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * @param Proceso $proceso
     * @param Indicador $indicador
     * @param \Illuminate\Support\Collection $valores
     */
    private function exportSingle(Proceso $proceso, Indicador $indicador, \Illuminate\Support\Collection $valores)
    {
        Excel::load(public_path('calidad/xls/single.xlsx'), function ($file) use ($indicador, $proceso, $valores) {

            $sheet = $file->sheet('Hoja');


            $sheet->cell('D3', function ($cell) use ($indicador) {
                $cell->setValue(utf8_encode($indicador->objetivo));
            });
            $sheet->cell('D4', function ($cell) use ($proceso) {
                $cell->setValue(utf8_encode($proceso->nombre));
            });
            $sheet->cell('B10', function ($cell) use ($indicador) {
                $cell->setValue(utf8_encode($indicador->minimo));
            });
            $sheet->cell('E10', function ($cell) use ($indicador) {
                $cell->setValue($indicador->satisfactorio);
            });
            $sheet->cell('H10', function ($cell) use ($indicador) {
                $cell->setValue($indicador->sobresaliente);
            });
            $sheet->cell('B12', function ($cell) use ($indicador) {
                $numerador = implode(' + ', $indicador->variables()->where('numerador', true)->pluck('nombre')->toArray());
                $cell->setValue(utf8_encode($numerador));
            });
            $n = 15;
            foreach ($indicador->periodos()->orderBy('orden')->get() as $periodo) {
                $sheet->cell('B' . $n, function ($cell) use ($periodo) {
                    $cell->setValue($periodo->nombre);
                });
                $sheet->cell('E' . $n, function ($cell) use ($valores, $periodo) {
                    $valor_encontrado = $valores->whereLoose('periodo_id', $periodo->id)->first();
                    $cell->setValue($valor_encontrado ? $valor_encontrado['valor'] : '');
                });
                $n++;
            }

            //   $file->addSheet($sheet);
        })->setFileName('Indicador ' . $indicador->nombre)->export('xlsx');
    }  /**
     * @param Proceso $proceso
     * @param Indicador $indicador
     * @param \Illuminate\Support\Collection $valores
     */
    private function exportDouble(Proceso $proceso, Indicador $indicador, \Illuminate\Support\Collection $valores)
    {
        Excel::load(public_path('calidad/xls/double.xlsx'), function ($file) use ($indicador, $proceso, $valores) {
            $file->setIncludeCharts();
            $sheet = $file->sheet('Hoja');

            $sheet->cell('D3', function ($cell) use ($indicador) {
                $cell->setValue(utf8_encode($indicador->objetivo));
            });
            $sheet->cell('D4', function ($cell) use ($proceso) {
                $cell->setValue(utf8_encode($proceso->nombre));
            });
            $sheet->cell('B10', function ($cell) use ($indicador) {
                $cell->setValue($indicador->minimo);
            });
            $sheet->cell('E10', function ($cell) use ($indicador) {
                $cell->setValue($indicador->satisfactorio);
            });
            $sheet->cell('H10', function ($cell) use ($indicador) {
                $cell->setValue($indicador->sobresaliente);
            });
            $sheet->cell('B12', function ($cell) use ($indicador) {
                $numerador = implode(' + ', $indicador->variables()->where('numerador', true)->pluck('nombre')->toArray());
                $denominador = implode(' + ', $indicador->variables()->where('numerador', false)->pluck('nombre')->toArray());
                $cell->setValue(utf8_encode($numerador) . ' / ' . utf8_encode($denominador));
            });
            $n = 15;
            foreach ($indicador->periodos()->orderBy('orden')->get() as $periodo) {
                $sheet->cell('B' . $n, function ($cell) use ($periodo) {
                    $cell->setValue($periodo->nombre);
                });
                $sheet->cell('E' . $n, function ($cell) use ($valores, $periodo) {
                    $valor_encontrado = $valores->whereLoose('periodo_id', $periodo->id)->whereLoose('numerador', true)->first();
                    $cell->setValue($valor_encontrado ? $valor_encontrado['valor'] : '');
                });
                $sheet->cell('F' . $n, function ($cell) use ($valores, $periodo) {
                    $valor_encontrado = $valores->whereLoose('periodo_id', $periodo->id)->whereLoose('numerador', false)->first();
                    $cell->setValue($valor_encontrado ? $valor_encontrado['valor'] : '');
                });
                $n++;
            }

            //   $file->addSheet($sheet);
        })->setFileName('Indicador ' . $indicador->nombre)->export('xlsx');
    }
}
