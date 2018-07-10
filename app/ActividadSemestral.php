<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActividadSemestral extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'trabajador_id', 'semestre', 'contenido'
    ];

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class, 'trabajador_id', 'Trabajador');
    }
}
