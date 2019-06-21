<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class UnidadCompetencia extends Model
{
    protected $table = 'plan_curricular.unidades_competencias';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'competencia_id','competencia_type','codigo'
    ];
}
