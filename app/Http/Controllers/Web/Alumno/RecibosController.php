<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Sga\Voucher;
use App\Semestre;
use Tesoreria\Models\Recibo;
use Tesoreria\Models\PagaloPe;
use Tesoreria\Models\CriterioPago;
use Illuminate\Support\Facades\DB;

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

        $pagaloSeleccionados = PagaloPe::where('persona_numero_documento', $alumno->Dni)
            ->whereIn('codigo_recibo', $vouchers->where('en_pagalo', true)->pluck('numero')->toArray())
            ->orderBy('fecha_hora', 'desc')
            ->get()
            ->keyBy('codigo_recibo');

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre->Semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));


        return view('app.alumno.recibos.index', compact('alumno', 'semestre', 'semestres', 'recibos', 'vouchers', 'cursos', 'pagaloSeleccionados'));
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
            ->where('recibos.anio', '>=', '2026')
            ->whereIn('recibos.precio_id', $criterios->toArray())
            ->whereNotIn('recibos.codigo', $alumno->vouchers()->where('semestre', '!=', $semestre->Semestre)->pluck('numero'))
            ->get();

        $recibos->map(function ($r) use ($vouchers) {
            $v = $vouchers->where('en_pagalo', false)->where('numero', $r->codigo)->first();

            $r->asignado = !!$v;
            $r->eliminable = $v ? !$v->matricula_id : true;
            $r->voucher_id = $v ? $v->id : null;

            return $r;
        });

        $pagaloPagos = PagaloPe::where('persona_numero_documento', $alumno->Dni)
            ->whereNotIn('codigo_recibo', $alumno->vouchers()->where('semestre', '!=', $semestre->Semestre)->pluck('numero'))
            ->where('fecha', '>=', '20260101')
            ->orderBy('fecha_hora', 'desc')
            ->get();

        $pagaloPagos->map(function ($p) use ($vouchers) {
            $v = $vouchers->where('en_pagalo', true)->where('numero', $p->codigo_recibo)->first();
            $p->asignado = !!$v;
            $p->eliminable = $v ? !$v->matricula_id : true;
            $p->voucher_id = $v ? $v->id : null;

            return $p;
        });

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre->Semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));


        return view('app.alumno.recibos.create', compact('alumno', 'semestre', 'semestres', 'recibos', 'vouchers', 'cursos', 'pagaloPagos'));
    }

    public function store(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'puede_registrar_recibos', $alumno);

        $origen = $request->get('origen', 'recibo');

        if ($origen === 'pagalo') {
            $this->validate($request, [
                'pagalo_id' => 'required'
            ]);

            $pagalo = PagaloPe::findOrFail($request->get('pagalo_id'));
            if ((string) $pagalo->persona_numero_documento !== (string) $alumno->Dni) {
                abort(403);
            }

            $registrado_anteriormente = $alumno->vouchers()->where('numero', $pagalo->codigo_recibo)->exists();

            if ($registrado_anteriormente) {
                return back()->withStatus('El pago de Págalo.pe que intentó seleccionar ya se encuentra registrado.')->withAlert('danger');
            };

            $fecha = $pagalo->fecha_hora;
            if (!$fecha && $pagalo->fecha && strlen((string) $pagalo->fecha) === 8) {
                $fecha = \Carbon\Carbon::createFromFormat('Ymd', (string) $pagalo->fecha)->format('Y-m-d H:i:s');
            }

            $alumno->vouchers()->create([
                'tipo' => 'tesoreria',
                'monto' => $pagalo->importe_soles,
                'numero' => $pagalo->codigo_recibo,
                'operacion' => $pagalo->codigo_oper ?: $pagalo->codigo_recibo,
                'archivo' => $pagalo->codigo_recibo,
                'en_tesoreria' => true,
                'en_pagalo' => true,
                'fecha' => $fecha ?: date('Y-m-d H:i:s'),
                'valido' => true,
                'user_id' => user()->getId(),
                'user_type' => get_class(user()),
                'semestre' => $request->get('semestre'),
                'validador_id' => user()->getId(),
                'validador_type' => get_class(user()),
                'motivo' => 'matricula'
            ]);

            return back();
        }

        $this->validate($request, [
            'recibo_id' => 'required'
        ]);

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
            'en_pagalo' => false,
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

    public function pagaloMock(Alumno $alumno, $pagalo)
    {
        $this->authorizeForUser(user(), 'puede_registrar_recibos', $alumno);

        $pagalo = PagaloPe::findOrFail($pagalo);
        if ((string) $pagalo->persona_numero_documento !== (string) $alumno->Dni) {
            abort(403);
        }

        return view('app.alumno.recibos.pagalo_mock', compact('alumno', 'pagalo'));
    }

    public function pagaloMockByCodigo(Alumno $alumno, $codigo)
    {
        $this->authorizeForUser(user(), 'puede_registrar_recibos', $alumno);

        $pagalo = PagaloPe::where('codigo_recibo', $codigo)
            ->where('persona_numero_documento', $alumno->Dni)
            ->firstOrFail();

        return view('app.alumno.recibos.pagalo_mock', compact('alumno', 'pagalo'));
    }

    public function destroy(Alumno $alumno, $voucher)
    {
        $voucher = $alumno->vouchers()->findOrFail($voucher);

        $this->authorizeForUser(user(), 'delete', $voucher);

        $voucher->delete();

        return back()->withStatus('Se quitó la selección del recibo.')->withAlert('warning');
    }
}
