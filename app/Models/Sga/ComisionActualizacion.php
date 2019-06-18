<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class ComisionActualizacion extends Model
{
    protected $table = 'plan_curricular.comisiones_actualizacion';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'cargo','nombre','vinculacion','plan_estudios_id'
    ];
}
