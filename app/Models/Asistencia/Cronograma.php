<?php

namespace App\Models\Asistencia;

use App\Horario;
use Illuminate\Database\Eloquent\Model;

class Cronograma extends Model
{
    protected $table = 'asistencia.cronogramas';
    protected $connection = 'sqlsrv';

    public function clases()
    {
        return $this->hasMany(Clase::class);
    }

    public function carga()
    {
        return $this->morphTo();
    }

    public function horario_inicio()
    {
        return $this->belongsTo(Horario::class, 'hora_inicio');
    }
}
