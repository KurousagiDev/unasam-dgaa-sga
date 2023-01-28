<?php

namespace App\Models\Indicadores;

use Illuminate\Database\Eloquent\Model;

class Ingresantes extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'indicadores.ingresantes';

    protected $casts = [
        'alumnos' => 'int'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
