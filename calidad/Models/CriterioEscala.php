<?php

namespace Calidad\Models;

use Calidad\Models\Model;

class CriterioEscala extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'calidad.criterio_escala';

    protected $fillable = [
        'criterio_id', 'escala_id', 'descripcion'
    ];

    protected $casts = [
        'criterio_id' => 'integer',
        'escala_id' => 'integer',
    ];

    public function criterio()
    {
        return $this->belongsTo(Criterio::class);
    }

    public function escala()
    {
        return $this->belongsTo(Escala::class);
    }

}
