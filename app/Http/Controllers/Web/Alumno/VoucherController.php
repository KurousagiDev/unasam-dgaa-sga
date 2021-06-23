<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Models\Sga\Voucher;
use App\Semestre;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class VoucherController extends Controller
{
    public function index (Alumno $alumno, Semestre $semestre)
    {
        abort(403, 'La subida de vouchers se habilitará a partir del 24/06/2021');
        if($semestre->Semestre != config('settings.semestre')){
            abort(403);
        }
        if(guard() == 'alumno'){
            if(user()->getId() !== $alumno->alumno){
               abort(403);
            }
        }

        $vouchers = $alumno->vouchers()->where('semestre', $semestre->Semestre)->with('alumno')->get();
        return view('app.alumno.voucher.index', compact('alumno','semestre','vouchers'));
    }

    public function store (Alumno $alumno, Semestre $semestre, Request $request)
    {
        $this->validate($request, [
            'archivo' => 'mimes:jpeg,bmp,png,pdf',
            'numero' => 'required',
            'monto' => 'required',
            'fecha' => 'required',
            'tipo' => 'required'
        ]);

        if(guard() == 'alumno'){
            abort(403, 'Fechas terminadas');
            if(user()->getId() !== $alumno->alumno){
                abort(403);
            }
        }
        if($semestre->Semestre != config('settings.semestre')){
            abort(403);
        }
        $data = $request->all();
        $data['user_id'] = user()->getId();
        $data['user_type'] = get_class(user());
        $data['semestre'] = $semestre->Semestre;
        $data['archivo'] = 'temp';


        $voucher = $alumno->vouchers()->create($data);
        $slug = implode('-', [
            $voucher->id, $alumno->getId(), 'voucher', $data['tipo'], $alumno->vouchers()->where('semestre', $semestre->Semestre)->count(), Carbon::now()->timestamp
        ]);
        $voucher->archivo = $slug  . '.' . $request->archivo->getClientOriginalExtension();
        $voucher->save();
        $request->archivo->move('res/vouchers', $slug . '.' . $request->archivo->getClientOriginalExtension());

        return back();
    }

    public function update (Voucher $voucher, Request $request)
    {
        if(guard() == 'alumno'){
            abort(403, 'Fechas terminadas');
            return back();
        }
        $data = $request->all();

        $data['validador_id'] = user()->getId();
        $data['validador_type'] = get_class(user());
        $voucher->update($data);

        return back();
    }
    public function destroy (Voucher $voucher)
    {
        if(guard() == 'alumno'){
            abort(403, 'Fechas terminadas');
            if(user()->getId() === $voucher->alumno_id){
                $voucher->delete();
            }
            return back();
        }
        $voucher->delete();

        return back();
    }
}
