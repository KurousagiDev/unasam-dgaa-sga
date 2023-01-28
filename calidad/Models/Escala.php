<?php

namespace Calidad\Models;

use Calidad\Models\Model;

class Escala extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'calidad.escalas';

    protected $fillable = [
        'codigo', 'nombre', 'valor', 'resumen'
    ];

    protected $casts = [
        'valor' => 'integer',
        'resumen' => 'integer'
    ];

    public function criterios ()
    {
        return $this->belongsToMany(Criterio::class, 'calidad.criterio_escala')->withPivot('descripcion');
    }
}
