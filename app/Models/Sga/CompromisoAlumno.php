<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class CompromisoAlumno extends Model
{
    protected $table = 'sga.alumno_compromiso';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'compromiso_id', 'aceptado', 'fecha_aceptacion'
    ];
}
