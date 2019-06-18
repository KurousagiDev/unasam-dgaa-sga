<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class CompetenciaAcademica extends Model
{
    protected $table = 'plan_curricular.competencias_academicas';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'plan_estudios_id'
    ];
}
