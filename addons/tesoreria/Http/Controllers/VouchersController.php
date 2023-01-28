<?php

namespace Tesoreria\Http\Controllers;

use App\Models\Sga\Voucher;
use DB;
use Illuminate\Http\Request;

class VouchersController extends Controller
{
    public function index()
    {
        $semestre = $this->inicializarSemestre();

        $vouchers = DB::connection('sqlsrv')->select('EXEC sga.kw_tesoreria_vouchers_index ?,?,?', [$semestre, (int)request('validos')?:0, (int)request('revisados')?:0]);
        $vouchers = $this->convierteConsultaAObjeto($vouchers);


        $this->authorizeForUser(user(), 'validar', Voucher::class);

        $busqueda = request('busqueda')?:'';
        if($busqueda){
            $vouchers = $vouchers->filter(function ($v) use ($busqueda){
                return $this->like($v->nombre_completo, $busqueda) || $this->like($v->codigo, $busqueda) || $this->like($v->numero, $busqueda);
            });
        }
        if((int)request('exonerados') === 1){
            $vouchers = $vouchers->filter(function ($v) use ($busqueda){
                return $this->like($v->tipo, 'exonerado') || $this->like($v->tipo, 'hermanos');
            });
        }

        $alumnos = $vouchers->groupBy('alumno_id')->paginate(15);

        return view('addons.tesoreria.vouchers.index', compact('alumnos','semestre'));
    }

    public function edit (Voucher $voucher)
    {
        return $voucher;
    }


    public function update (Voucher $voucher, Request $request)
    {
        $voucher->update($request->all());
        return back();
    }
    public function destroy (Voucher $voucher, Request $request)
    {

        $this->authorizeForUser(user(), 'delete', $voucher);
        $voucher->delete();
        return back();
    }

    public function like($text, $needle)
    {
        return starts_with($text, $needle) || ends_with($text, $needle);

    }
}
