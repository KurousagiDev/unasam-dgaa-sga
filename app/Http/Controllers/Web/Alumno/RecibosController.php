<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Sga\Voucher;
use App\Semestre;
use Tesoreria\Models\Recibo;
use Tesoreria\Models\CriterioPago;
use DB;

class RecibosController extends Controller
{
    public function index(Alumno $alumno)
    {
        $this->authorizeForUser(user(), 'puede_registrar_recibos', $alumno);

        $semestres = $alumno->rendimientos()->join('Semestre', 'Semestre.Semestre', '=', 'Rendimiento.Semestre')
            ->select('Semestre.orden', 'Rendimiento.Semestre as id', 'Rendimiento.Semestre as nombre')->distinct()->orderBy('Semestre.orden', 'desc')
            ->get();

        $semestre = $this->inicializarSemestre();
        $semestre = Semestre::findOrFail($semestre);
        $criterios = CriterioPago\Tipo::whereIn('codigo', ['matricula_nivelacion', 'matricula_regular', 'matricula_extemporanea', 'matricula_ingresantes'])->with('criterios')->get();
        $criterios = $criterios->pluck('criterios')->flatten()->pluck('precio_id');

        $vouchers = $alumno->vouchers()->where('semestre', $semestre->Semestre)->get();

        $recibos = Recibo::select('recibos.id', 'recibos.codigo', 'recibos.uuid', 'recibos.monto', 'precios.codigo as codigo_pago', 'precios.nombre', 'personas.numero_documento', 'recibos.anulado')
            ->join('personas', 'personas.id', '=', 'recibos.persona_id')->join('precios', 'precios.id', '=', 'recibos.precio_id')
            ->where('personas.numero_documento', $alumno->Dni)->whereIn('recibos.precio_id', $criterios->toArray())
            ->where('recibos.anio', '>=', '2023')
            ->whereNotIn('recibos.codigo', $alumno->vouchers()->where('semestre', '!=', $semestre->Semestre)->pluck('numero'))
            ->get();

        $recibos->map(function ($r) use ($vouchers) {
            $v = $vouchers->where('numero', $r->codigo)->first();

            $r->asignado = !!$v;
            $r->eliminable = $v ? !$v->matricula_id : true;
            $r->voucher_id = $v ? $v->id : null;

            return $r;
        });

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre->Semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));


        return view('app.alumno.recibos.index', compact('alumno', 'semestre', 'semestres', 'recibos', 'vouchers', 'cursos'));
    }

    public function create(Alumno $alumno)
    {
        $this->authorizeForUser(user(), 'puede_registrar_recibos', $alumno);

        $semestres = $alumno->rendimientos()->join('Semestre', 'Semestre.Semestre', '=', 'Rendimiento.Semestre')
            ->select('Semestre.orden', 'Rendimiento.Semestre as id', 'Rendimiento.Semestre as nombre')->distinct()->orderBy('Semestre.orden', 'desc')
            ->get();

        $semestre = $this->inicializarSemestre();
        $semestre = Semestre::findOrFail($semestre);
        $criterios = CriterioPago\Tipo::whereIn('codigo', ['matricula_nivelacion', 'matricula_regular', 'matricula_extemporanea', 'matricula_ingresantes'])->with('criterios')->get();
        $criterios = $criterios->pluck('criterios')->flatten()->pluck('precio_id');

        $vouchers = $alumno->vouchers()->where('semestre', $semestre->Semestre)->get();

        $recibos = Recibo::select('recibos.id', 'recibos.codigo', 'recibos.uuid', 'recibos.monto', 'precios.codigo as codigo_pago', 'precios.nombre', 'personas.numero_documento', 'recibos.anulado')
            ->join('personas', 'personas.id', '=', 'recibos.persona_id')->join('precios', 'precios.id', '=', 'recibos.precio_id')
            ->where('personas.numero_documento', $alumno->Dni)
            ->where('recibos.anio', '>=', '2023')
            ->whereIn('recibos.precio_id', $criterios->toArray())
            ->whereNotIn('recibos.codigo', $alumno->vouchers()->where('semestre', '!=', $semestre->Semestre)->pluck('numero'))
            ->get();

        $recibos->map(function ($r) use ($vouchers) {
            $v = $vouchers->where('numero', $r->codigo)->first();

            $r->asignado = !!$v;
            $r->eliminable = $v ? !$v->matricula_id : true;
            $r->voucher_id = $v ? $v->id : null;

            return $r;
        });

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre->Semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));


        return view('app.alumno.recibos.create', compact('alumno', 'semestre', 'semestres', 'recibos', 'vouchers', 'cursos'));
    }

    public function store(Alumno $alumno, Request $request)
    {
        $this->validate($request, [
            'recibo_id' => 'required'
        ]);
        $this->authorizeForUser(user(), 'puede_registrar_recibos', $alumno);

        $recibo = Recibo::where('anulado', false)->findOrFail($request->get('recibo_id'));

        $registrado_anteriormente = $alumno->vouchers()->where('numero', $recibo->codigo)->exists();

        if ($registrado_anteriormente) {
            return back()->withStatus('El recibo que intentó seleccionar ya se encuentra registrado.')->withAlert('danger');
        };

        $alumno->vouchers()->create([
            'tipo' => 'tesoreria',
            'monto' => $recibo->monto,
            'numero' => $recibo->codigo,
            'operacion' => $recibo->codigo,
            'archivo' => $recibo->uuid,
            'en_tesoreria' => true,
            'fecha' => $recibo->created_at,
            'valido' => true,
            'user_id' => user()->getId(),
            'user_type' => get_class(user()),
            'semestre' => $request->get('semestre'),
            'validador_id' => user()->getId(),
            'validador_type' =>  get_class(user()),
            'motivo' => 'matricula'
        ]);

        return back();
    }

    public function destroy(Alumno $alumno, $voucher)
    {
        $voucher = $alumno->vouchers()->findOrFail($voucher);

        $this->authorizeForUser(user(), 'delete', $voucher);

        $voucher->delete();

        return back()->withStatus('Se quitó la selección del recibo.')->withAlert('warning');
    }
}
