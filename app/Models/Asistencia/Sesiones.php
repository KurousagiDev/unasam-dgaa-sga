<?php

namespace App\Models\Asistencia;

use App\CursoProgramadoGrupo;
use App\Horario;
use Illuminate\Database\Eloquent\Model;

class Sesiones extends Model
{
    protected $table = 'asistencia.sesiones';
    protected $connection = 'sqlsrv';
    public $timestamps = false;

    protected $fillable = [
        'numero_sesion','curso_programado_type', 'curso_programado_id', 'tipo_sesion','semestre','trabajador_id','sesion_id',
        'curso_id'
    ];
    public function clases()
    {
        return $this->hasMany(Clases::class, 'sesion_id');
    }

    public function curso_programado()
    {
        return $this->morphTo();
    }

    public function curso_programado_grupo()
    {
        return $this->hasMany(CursoProgramadoGrupo::class,'curso_programado_id');
    }

    public function horario_inicio()
    {
        return $this->belongsTo(Horario::class, 'hora_inicio');
    }
}
