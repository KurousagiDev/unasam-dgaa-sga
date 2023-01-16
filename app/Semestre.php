<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Semestre extends Model
{
    protected $connection = 'sqlsrv';
    protected $primaryKey = 'Semestre';
    protected $table = 'Semestre';
    public $timestamps = false;

    protected $casts = [
        'Semestre' => 'string',
        'tiene_ingresantes' => 'boolean',
        'conectado_tesoreria' => 'boolean'
    ];

    protected $visible = [
        'Semestre', 'nombre', 'id'
    ];

    public function scopeOrdenado($query)
    {
        return $query->orderBy('Semestre', 'Desc');
    }
}
