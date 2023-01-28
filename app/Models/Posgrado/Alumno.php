<?php

namespace App\Models\Posgrado;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $table = 'alumnos';
    protected $connection = 'posgrado';
    protected $appends = ['nombre_completo'];


    public function getNombreCompletoAttribute()
    {
        $nombres = [
            $this->apellido_paterno ?: '',
            $this->apellido_materno ?: '',
            $this->nombre ?: '',
        ];
        return implode(' ', $nombres);
    }
    /**
     * Retorna la persona a la que pertenece este alumno
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    /**
     * Retorna la currícula del alumno
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function curricula()
    {
        return $this->belongsTo(Curricula::class);
    }

}
