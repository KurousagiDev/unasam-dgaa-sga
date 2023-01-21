<?php

namespace App\Policies;

use App\Models\Sga\Voucher;
use App\Rendimiento;
use App\Semestre;
use Illuminate\Auth\Access\HandlesAuthorization;

class VoucherPolicy
{
    use HandlesAuthorization;


    /**
     * Create a new policy instance.
     *
     */
    public function __construct()
    {
        //
    }


    public function viewAny($user, $model)
    {
        if (guard() == 'admin') {
            return false;
        }
        return true;
    }

    public function create($user, $model, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = Semestre::findOrFail(config('settings.semestre'));
        }
        $matriculado = Rendimiento::where('Semestre', $semestre->Semestre)->where('Alumno', $user->getId())->get()->count() > 0;
        $habilitado =  $matriculado && $semestre->Semestre === config('settings.semestre') && config('settings.subir_vouchers');

        if(!$habilitado){
            abort(403, 'El proceso de subida de váuchers ha finalizado.');
        }
        return $habilitado;
    }

    public function validar($user, $model, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = Semestre::findOrFail(config('settings.semestre'));
        }
        if (guard() == 'admin') {
            return $user->esTesoreria();
        }
        return false;
    }

    public function edit($usuario, Voucher $voucher, $semestre = null)
    {
        if (guard() == 'admin') {
            return $usuario->esTesoreria();
        }
        return false;
    }

    public function delete($usuario, Voucher $voucher)
    {
        $no_eliminable = !!$voucher->matricula_id;

        if(!$voucher->externo){
            $no_eliminable = $no_eliminable || $voucher->valido;
        }

        if ($no_eliminable) {
            return abort(403, 'Ya está validado');
        }
        
        if ($voucher->semestre !== config('settings.semestre')) {
            return abort(403, 'Voucher de otro semestre');
        }

        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $voucher->alumno->Escuela);
        }
        return $usuario->getId() === $voucher->alumno_id;
    }

    public function before($usuario, $ability)
    {
        if ($usuario->administrador()) {
            return true;
        }
    }

}
