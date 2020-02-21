<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class EvaluacionCoherencia extends Model
{
    protected $table = 'plan_curricular.evaluacion_coherencia';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'curso_id', 'competencia_id','competencia_type','calificacion'
    ];
    
    public function competencia ()
    {
        return $this->morphTo();
    }
}
