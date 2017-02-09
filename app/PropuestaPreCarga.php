<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PropuestaPreCarga extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'semestre', 'trabajador_id', 'escuela_id', 'curso', 'curricula', 'teoria', 'practica',
    ];

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class, 'trabajador_id', 'Trabajador');
    }
}
