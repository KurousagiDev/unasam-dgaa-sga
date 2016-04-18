<?php

namespace App\Policies;

use App\Trabajador;
use Illuminate\Auth\Access\HandlesAuthorization;

class SilaboPolicy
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


    public function create($usuario, $silabo)
    {
        // dd($trabajador->Trabajador);
        return false;
    }

}
