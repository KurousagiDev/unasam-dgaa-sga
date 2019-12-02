<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class CompetenciaEspecifica extends Model
{
    protected $table = 'plan_curricular.competencias_especificas';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'area_desempenio_id'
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

    public function unidadescompetenciasespecificas(){
        return $this->hasMany(UnidadCompetencia::class,'competencia_id','id')
            ->where('competencia_type','App\Models\Sga\CompetenciaEspecifica');
    }

    public function evaluaciones()
    {
        return $this->morphMany(EvaluacionCoherencia::class, 'competencia');
    }
}
