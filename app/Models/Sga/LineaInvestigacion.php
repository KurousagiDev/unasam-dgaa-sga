<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class LineaInvestigacion extends Model
{
    protected $table = 'plan_curricular.lineas_investigacion';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'linea','definicion','objetivos', 'plan_estudios_id'
    ];
}
