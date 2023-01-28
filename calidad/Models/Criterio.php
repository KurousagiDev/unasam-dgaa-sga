<?php

namespace Calidad\Models;

use Calidad\Models\Model;

class Criterio extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'calidad.criterios';

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'resultado_id'
    ];

    protected $casts = [
        'resultado_id' => 'integer'
    ];

    public function resultado ()
    {
        return $this->belongsTo(Resultado::class);
    }

    public function escalas ()
    {
        return $this->belongsToMany(Escala::class, 'calidad.criterio_escala')->withPivot('descripcion');
    }

    public function preguntas ()
    {
        return $this->hasMany(Pregunta::class);
    }
}
