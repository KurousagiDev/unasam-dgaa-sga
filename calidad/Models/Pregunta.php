<?php

namespace Calidad\Models;

use Calidad\Models\Model;

class Pregunta extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'calidad.preguntas';

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'criterio_id'
    ];

    protected $casts = [
        'criterio_id' => 'integer'
    ];

    public function criterio ()
    {
        return $this->belongsTo(Criterio::class);
    }

}
