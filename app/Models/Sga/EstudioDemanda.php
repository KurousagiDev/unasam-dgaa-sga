<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class EstudioDemanda extends Model
{
    protected $table = 'plan_curricular.estudio_demanda';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'demanda_ocupacional', 'oferta_formativa', 'balance', 'demanda_social', 'evaluacion_objetivos'
    ];

    public function plan()
    {
        return $this->belongsTo(PlanEstudio::class);
    }
}
