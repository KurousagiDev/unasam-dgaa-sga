<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;

class Progreso extends Model
{
    protected $table = 'evaluaciones.progresos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'evaluacion_id', 'usuario_id', 'usuario_type', 'preguntas_pendientes', 'preguntas_respondidas', 'estado', 'terminado'
    ];

    protected $casts = [
        'terminado' => 'boolean'
    ];

    public function respuestas()
    {
        return $this->hasMany(Respuesta::class);
    }

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }

    public function usuario()
    {
        return $this->morphTo();
    }
}
