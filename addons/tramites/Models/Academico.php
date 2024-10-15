<?php

namespace Tramites\Models;

use App\Alumno;
use Illuminate\Database\Eloquent\Model;

class Academico extends Model
{
    protected $table = 'tramites.academicos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'alumno_id', 'semestre_id', 'aprobado', 'revisado', 'observacion', 'motivo', 'descripcion', 'tipo'
    ];

    protected $casts = [
        'aprobado' => 'boolean',
        'revisado' => 'boolean'
    ];

    public function alumno () {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'alumno');
    }
}
