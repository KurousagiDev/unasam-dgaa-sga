<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.alumnos';

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
