<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReforzamientoHorario extends Model
{
    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class,'trabajador_id','Trabajador');
    }
    public function horario()
    {
        return $this->belongsTo(Horario::class,'horario_id','Horario');
    }
}
