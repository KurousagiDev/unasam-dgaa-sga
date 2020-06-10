<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Respuesta extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.respuestas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'progreso_id', 'alternativa_id', 'pregunta_id'
    ];

    public function alternativa()
    {
        return $this->belongsTo(Alternativa::class);
    }
    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class);
    }
}
