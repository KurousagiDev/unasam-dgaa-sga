<?php

namespace App\Models\Asistencia;

use App\Horario;
use Illuminate\Database\Eloquent\Model;

class Sesiones extends Model
{
    protected $table = 'asistencia.sesiones';
    protected $connection = 'sqlsrv';
    public $timestamps = false;

    protected $fillable = [
        'numero_sesion','curso_programado_type', 'curso_programado_id', 'tipo_sesion','semestre'
    ];
    public function clases()
    {
        return $this->hasMany(Clases::class, 'sesion_id');
    }


    public function curso_programado()
    {
        return $this->morphTo();
    }

    public function horario_inicio()
    {
        return $this->belongsTo(Horario::class, 'hora_inicio');
    }
}
