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
    public function index(Alumno $alumno, Semestre $semestre)
    {
        $this->authorizeForUser(user(), 'viewAny', Voucher::class);

        $vouchers = $alumno->vouchers()->with('alumno')->get();
        return view('app.alumno.voucher.index', compact('alumno', 'semestre', 'vouchers'));
    }

    public function create(Alumno $alumno, Semestre $semestre)
    {
        $this->authorizeForUser(user(), 'create', [Voucher::class, $semestre]);

        $vouchers = $alumno->vouchers()->where('semestre', $semestre->Semestre)->with('alumno')->get();
        return view('app.alumno.voucher.create', compact('alumno', 'semestre', 'vouchers'));
    }

    public function store(Alumno $alumno, Semestre $semestre, Request $request)
    {
       $this->validate($request, [
            'archivo' => 'mimes:jpg,jpeg,bmp,png,pdf|max:1500',
            'numero' => 'required',
            'monto' => 'required',
            'fecha' => 'required',
            'tipo' => 'required'
        ]);

        $this->authorizeForUser(user(), 'create', [Voucher::class, $semestre]);

        if ($semestre->Semestre != config('settings.semestre')) {
            abort(403);
        }
        $data = $request->all();
        $data['user_id'] = user()->getId();
        $data['user_type'] = get_class(user());
        $data['semestre'] = $semestre->Semestre;
        $data['motivo'] = 'matricula';
        $data['en_tesoreria'] = false;


        $slug = implode('-', [
            $alumno->getId(), 'voucher', $data['tipo'], $alumno->vouchers()->where('semestre', $semestre->Semestre)->count(), Carbon::now()->timestamp
        ]);
        $data['archivo'] = $slug . '.' . $request->archivo->getClientOriginalExtension();

        $request->archivo->move('res/vouchers', $slug . '.' . $request->archivo->getClientOriginalExtension());
        $voucher = $alumno->vouchers()->create($data);

        $voucher->save();

        return back();
    }

    public function update(Voucher $voucher, Request $request)
    {
        $this->authorizeForUser(user(), 'edit', $voucher);

        $data = $request->all();

        $data['revisado'] = true;
        $data['validador_id'] = user()->getId();
        $data['validador_type'] = get_class(user());
        $voucher->update($data);

        return back();
    }

    public function destroy(Voucher $voucher)
    {
        $this->authorizeForUser(user(), 'delete', $voucher);

        $voucher->delete();

        return back();
    }
}
