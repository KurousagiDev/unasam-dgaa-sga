<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Foto extends Model
{
    use SoftDeletes;

    protected $connection = 'sqlsrv';

    protected $table = 'sga.fotos';

    protected $fillable = [
        'notificar', 'foto_correcta', 'alumno_id', 'semestre', 'mensaje', 'revisado'
    ];

    protected $casts = [
        'foto_correcta' => 'boolean',
        'notificar' => 'boolean',
        'revisado' => 'boolean'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'alumno');
    }

    public function getMensajeAttribute($value)
    {
        return utf8_encode($value);
    }
}
