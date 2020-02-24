<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class ActividadRSU extends Model
{
    protected $table = 'plan_curricular.actividades_rsu';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion'
    ];
}
