<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class PlanProblema extends Model
{
    protected $table = 'plan_curricular.plan_problemas';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'curso_id'
    ];
}
