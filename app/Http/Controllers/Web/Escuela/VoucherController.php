<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Models\Alumno\Dni;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        //abort(403, 'Proceso de validación finalizado');
        $this->authorizeForUser(user(), 'validarVouchers', $escuela);

        $escuelas = user()->escuelas()->orderBy('nombre')->get();
        $pendientes = $request->has('pendientes')?$request->get('pendientes') == '1':true;
        $vouchers = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_vouchers_index ?', [$escuela->id]);
        $vouchers = $this->convierteConsultaAObjeto($vouchers);
        if($pendientes){
            $vouchers = $vouchers->where('valido', false);
        }

        return view('app.escuela.voucher.index', compact('escuelas', 'escuela', 'vouchers', 'pendientes'));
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
     * @param Escuela $escuela
     * @param Dni $dni
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Request $request, Escuela $escuela, $alumno)
    {
        $this->authorizeForUser(user(), 'validarVouchers', $escuela);
        Dni::where('alumno_id', $alumno)->update($request->only(['revisado','validado']));

        return back();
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
