<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'sga.inscripciones';

    protected $fillable = [
        'trabajador_id', 'fecha_inscripcion'
    ];


}
