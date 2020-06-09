<?php

namespace App\Models\Evaluacion;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Progreso extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.progresos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'evaluacion_id', 'usuario_id', 'usuario_type', 'preguntas_pendientes', 'preguntas_respondidas', 'estado', 'terminado', 'hora_fin'
    ];

    protected $casts = [
        'terminado' => 'boolean'
    ];


    public function getFinalizadoAttribute()
    {
        $hora_fin = Carbon::parse($this->hora_fin);
        return $this->terminado || $hora_fin->isPast();

    }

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
