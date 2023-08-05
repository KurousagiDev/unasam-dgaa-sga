<?php

namespace App\Models\Sga;

use App\Models\EvaluacionCompetencias\Indicador;
use App\Models\EvaluacionCompetencias\Nivel;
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

    protected $casts = [
        'curso_id' => 'int'
    ];

    protected $appends = [
        'eliminar', 'nuevo', 'seleccionado'
    ];

    public function getEliminarAttribute()
    {
        return false;
    }
    public function getNuevoAttribute()
    {
        return false;
    }
    public function getSeleccionadoAttribute()
    {
        return false;
    }

    public function indicadores()
    {
        return $this->hasMany(Indicador::class, 'capacidad_id');
    }
    public function niveles()
    {
        return $this->hasMany(Nivel::class,'capacidad_id');
    }

}
