<?php

namespace App\Models\Sga;

use App\Curso;
use App\Resolucion;
use App\Trabajador;
use Illuminate\Database\Eloquent\Model;

class ObservacionCalidad extends Model
{
    protected $table = 'plan_curricular.observaciones_calidad';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'plan_id','observacion','nombre','fecha_observacion','user_id','pdf'
    ];

    protected $casts = [
        'pdf' => 'boolean'
    ];

}
