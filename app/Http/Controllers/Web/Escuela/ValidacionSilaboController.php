<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\Models\Sga\RecomendacionSilabo;
use App\Models\Sga\Silabo;
use App\Traits\AsignaVariables;
use App\Http\Requests\EscuelaRequest as Request;
use Carbon\Carbon;
use DB;
use PDF;
use App\Http\Controllers\Controller;
use App\Models\Sga\Duracion;

use Chumper\Zipper\Facades\Zipper;

class ValidacionSilaboController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();
        $semestre = $this->inicializarSemestre($request);
        $silabos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_silabo_validacion_index ?,?', [$semestre, $escuela->escuela_id]);
        $silabos = $this->convierteConsultaAObjeto($silabos);

        return view(
            'app.escuela.silabo.validacion.index',
            compact('escuela', 'escuelas', 'semestre', 'semestres', 'silabos')
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Escuela $escuela, Request $request)
    {
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();
        $semestre = $this->inicializarSemestre($request);
        $silabos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_silabo_validacion_index ?,?', [$semestre, $escuela->escuela_id]);
        $silabos = $this->convierteConsultaAObjeto($silabos);
        set_time_limit(-1);
        $nombre_directorio = 'res/silabos_competencias/' . $semestre . '/' . str_slug($silabos->first()?$silabos->first()->escuela->nombre:'-');
        foreach ($silabos as $silabo) {

            $cursoprogramado = CursoProgramado::findOrFail($silabo->CursoProgramado);
            //Igualar escuela, curricula, y curso para sacar datos del curso sale del cursoprogramado
            $trabajador = $cursoprogramado->trabajadorteoria;
            $duracion = Duracion::where('semestre', $cursoprogramado->Semestre)->first();
            $formulas = Formula::where('curso_programado_id', $cursoprogramado->CursoProgramado)->where('variable_id', 0)->get();
            $formulas->map(function ($formula) {
                $formula->detalle = Formula::where('variable_id', $formula->id)->where('tipo', 1)->get();
                return $formula;
            });

            
            $nombre_silabo = str_slug($silabo->docente->nombre_completo . ' - ' . $silabo->curso->nombre . ' - ' .  $silabo->seccion) . '.pdf';
            PDF::loadView('app.trabajador.silabo_competencias.print', compact('trabajador', 'cursoprogramado', 'duracion', 'formulas'))
                ->setOption('enable-javascript', true)
                ->setOption('javascript-delay', 1500)
                ->setPaper('A4')
                ->setOption('no-stop-slow-scripts', true)
                ->save($nombre_directorio . '/' .  $nombre_silabo, true);
        }

        $files = glob($nombre_directorio);
        // $path = public_path() . "/res/fotos/new/fotos.zip";
        //  $headers = [ 'Content-Type' => 'application/octet-stream' ];
        Zipper::make($nombre_directorio . '.zip')->add($files)->close();

        return redirect($nombre_directorio . '.zip');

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
    public function show(Escuela $escuela, $silabo, Request $request)
    {
        $silabo = Silabo::findOrFail($silabo);

        if ($escuela->escuela_id != $silabo->curso_programado->Escuela) {
            abort(403, 'Este curso no corresponde a esta escuela');
        }
        $formulas = $silabo->curso_programado->formulas()->where('variable_id', 0)->get();
        $formulas->map(function ($formula) {
            $formula->detalle = Formula::where('variable_id', $formula->id)->where('tipo', 1)->get();
            return $formula;
        });
        $notificaciones = $silabo->curso_programado->notificaciones_incumplimiento()
            ->where('motivo_notificacion', 'silabo_competencias')->get();
        return view(
            'app.escuela.silabo.validacion.show',
            compact('escuela', 'silabo', 'formulas', 'notificaciones')
        );
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Escuela $escuela
     * @param $silabo
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Escuela $escuela, $silabo, Request $request)
    {
        $silabo = Silabo::findOrFail($silabo);

        if ($escuela->escuela_id != $silabo->curso_programado->Escuela) {
            abort(403, 'Este curso no corresponde a esta escuela');
        }
        $formulas = $silabo->curso_programado->formulas()->where('variable_id', 0)->get();
        $formulas->map(function ($formula) {
            $formula->detalle = Formula::where('variable_id', $formula->id)->where('tipo', 1)->get();
            return $formula;
        });
        $notificaciones = $silabo->curso_programado->notificaciones_incumplimiento()->where('motivo_notificacion', 'silabo_competencias')->get();

        return view(
            'app.escuela.silabo.validacion.edit',
            compact('escuela', 'silabo', 'formulas', 'notificaciones')
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Escuela $escuela
     * @param $silabo
     * @param Request|\Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Escuela $escuela, $silabo, Request $request)
    {
        $silabo = Silabo::findOrFail($silabo);


        if ($escuela->escuela_id != $silabo->curso_programado->Escuela) {
            abort(403, 'Este curso no corresponde a esta escuela');
        }


        $silabo->revisado = true;
        $silabo->valido = $request->get('valido');
        $silabo->validador_id = user()->getId();
        $silabo->fecha_validacion = Carbon::now()->toDateTimeString();

        $silabo->save();

        return response([
            'valido' => $silabo->valido
        ], 200);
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
    public function ver_recomendacion(Escuela $escuela, Request $request)
    {
        $recomendacion = RecomendacionSilabo::where('CursoProgramado', $request->get('cursoprogramado'))->first();
        $cursoprogramado = CursoProgramado::where('CursoProgramado', $request->get('cursoprogramado'))->first();
        return view('app.escuela.silabo.recomendacion', compact('recomendacion', 'escuela', 'cursoprogramado'));
    }
}
