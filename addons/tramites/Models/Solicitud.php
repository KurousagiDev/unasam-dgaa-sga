<?php

namespace Tramites\Models;

use App\Alumno;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = 'tramites.solicitudes';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'alumno_id', 'semestre_id', 'aprobado', 'revisado', 'observacion', 'motivo', 'descripcion', 'dirigido_a'
    ];

    protected $casts = [
        'aprobado' => 'boolean',
        'revisado' => 'boolean'
    ];

    public function alumno () {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'alumno');
    }
}
