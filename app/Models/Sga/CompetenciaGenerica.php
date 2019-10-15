<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class CompetenciaGenerica extends Model
{
    protected $table = 'plan_curricular.competencias_genericas';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'modelo_educativo_id', 'codigo'
    ];

    public function unidadescompetenciasgenericas()
    {
        return $this->hasMany(UnidadCompetencia::class, 'competencia_id', 'id')
            ->where('competencia_type', 'App\Models\Sga\CompetenciaGenerica');
    }

    public function evaluaciones()
    {
        return $this->morphMany(EvaluacionCoherencia::class, 'competencia');
    }
}
