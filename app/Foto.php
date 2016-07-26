<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Foto extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tiene_foto', 'foto_correcta', 'alumno_id', 'semestre'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'Alumno');
    }
}
