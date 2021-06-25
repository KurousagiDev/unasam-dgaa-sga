<?php

namespace Calidad\Models;

use Calidad\Models\Model;

class Resultado extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'calidad.resultados';

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'meta'
    ];

    protected $casts = [
        'id' => 'integer',
        'meta' => 'integer',
    ];

    public function escuelas ()
    {
        return $this->belongsToMany(Escuela::class, 'calidad.escuela_resultado');
    }

    public function criterios ()
    {
        return $this->hasMany(Criterio::class);
    }
}
