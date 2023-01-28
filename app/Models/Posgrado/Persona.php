<?php

namespace App\Models\Posgrado;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'personas';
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
}
