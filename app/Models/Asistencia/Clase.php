<?php

namespace App\Models\Asistencia;

use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    protected $table = 'asistencia.clases';
    protected $connection = 'sqlsrv';
    public $timestamps = false;

    protected $fillable = [
        'tema'
    ];

}
