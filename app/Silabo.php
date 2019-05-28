<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Silabo extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'semestre', 'curricula', 'curso', 'nombre', 'slug', 'escuela_id', 'seccion'
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function curso_programado()
    {
        return $this->belongsTo(CursoProgramado::class, 'curso', 'Curso')
            ->where('Escuela', $this->escuela_id)
            ->where('Curricula', $this->curricula)
            ->where('Seccion', $this->seccion)
            ->where('Semestre', $this->semestre);
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso', 'Curso')
            ->where('Escuela', $this->escuela_id)
            ->where('Curricula', $this->curricula);
    }

}

