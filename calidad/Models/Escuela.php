<?php

namespace Calidad\Models;

use Calidad\Models\Model;

class Escuela extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'calidad.escuelas';

    protected $fillable = [
        'codigo', 'nombre', 'abreviatura', 'activo', 'facultad_id'
    ];

    public function resultados ()
    {
        return $this->belongsToMany(Resultado::class, 'calidad.escuela_resultado');
    }

    public function cursos ()
    {
        return $this->hasMany(Curso::class);
    }
}
