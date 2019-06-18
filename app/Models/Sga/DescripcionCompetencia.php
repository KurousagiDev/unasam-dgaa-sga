<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class DescripcionCompetencia extends Model
{
    protected $table = 'plan_curricular.descripcion_competencias';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'competencias_academicas_id'
    ];
}
