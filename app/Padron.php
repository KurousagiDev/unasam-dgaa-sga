<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Padron extends Model
{
    /**
     * @var string
     *
     * Vista padrones, el semestre se cabia en la base de datos.
     */
    protected $connection = 'sqlsrv';
    protected $table = 'padrones';
    protected $primaryKey = 'codigo';

    protected $casts = [
        'codigo' => 'string'
    ];

    public function scopeOrdenado($query)
    {
        return $query->orderBy('facultad', 'Desc')->orderBy('escuela', 'Desc')->orderBy('alumno','Asc');
    }
}
