<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Alumno;
use App\Escuela;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use App\Http\Controllers\Controller;
use App\Semestre;
use Illuminate\Http\Request;
use Tesoreria\Models\CriterioPago;
use Tesoreria\Models\Recibo;

class ValidacionMatriculaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, $semestre, Request $request)
    {
        $this->authorizeForUser(user(), 'validarMatriculas', $escuela);

        $semestre = Semestre::findOrFail($semestre);
        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_matriculas_validacion_index ?,?', [$semestre->Semestre, $escuela->id]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        $criterios = CriterioPago\Tipo::whereIn('codigo', ['matricula_nivelacion', 'matricula_regular', 'matricula_extemporanea', 'matricula_ingresantes'])->with('criterios')->get();
        $criterios = $criterios->pluck('criterios')->flatten()->pluck('precio_id');

        $pagos = Recibo::select('recibos.id', 'recibos.codigo', 'recibos.uuid', 'recibos.monto', 'precios.codigo as codigo_pago', 'precios.nombre', 'personas.numero_documento')
            ->join('personas', 'personas.id', '=', 'recibos.persona_id')->join('precios', 'precios.id', '=', 'recibos.precio_id')
            ->whereIn('personas.numero_documento', $alumnos->pluck('dni'))->whereIn('recibos.precio_id', $criterios->toArray())
            ->where('recibos.anulado', false)->get();

        $alumnos->map(function ($a) use ($pagos) {
            $a->recibos = $pagos->where('numero_documento', $a->dni);
            $a->monto_valido = $a->recibos->sum('monto');
            $a->monto_valido_formateado = number_format($a->recibos->sum('monto'), 2);
            return $a;
        });
        
        return $alumnos;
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
     * Update the specified resource in storage.
     *
     * @param Escuela $escuela
     * @param $silabo
     * @param Request|\Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function validar($alumno, Request $request)
    {
        $alumno = Alumno::where('id', $alumno)->firstOrFail();
        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'validarMatricula', [$alumno, $semestre]);

        $alumno->matriculas()->create([
            'validador_id' => user()->getId(),
            'validador_type' => get_class(user()),
            'validado' => true,
            'fecha_validacion' => Carbon::now(),
            'semestre' => $semestre,
            'exonerado' => $request->get('exonerado')
        ]);

        $alumno->pago = true;
        $alumno->save();

        $alumno->rendimientosSinCurricula($semestre)->update([
            'modificable' => false
        ]);

        return response([], 200);
    }

    public function eliminar($alumno, Request $request)
    {
        $alumno = Alumno::where('id', $alumno)->firstOrFail();
        $semestre = $this->inicializarSemestre($request);


        $this->authorizeForUser(user(), 'validarMatricula', [$alumno, $semestre]);

        $alumno->matriculas()->where('semestre', $semestre)->delete();

        $alumno->pago = false;
        $alumno->save();

        $alumno->rendimientosSinCurricula($semestre)->update([
            'modificable' => true
        ]);

        return response([], 200);
    }
}
