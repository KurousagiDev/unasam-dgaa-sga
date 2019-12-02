<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class PlanCapacidad extends Model
{
    protected $table = 'plan_curricular.plan_capacidades';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'nombre', 'curso_id'
    ];

    protected $appends = [
        'eliminar', 'nuevo'
    ];

    public function getEliminarAttribute()
    {
        return false;
    }
    public function getNuevoAttribute()
    {
        return false;
    }

}
