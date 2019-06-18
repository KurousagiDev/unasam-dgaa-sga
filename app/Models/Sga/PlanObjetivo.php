<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class PlanObjetivo extends Model
{
    protected $table = 'plan_curricular.plan_estudio_objetivos';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'plan_estudios_id'
    ];
}
