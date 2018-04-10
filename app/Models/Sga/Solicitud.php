<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = 'sga.solicitudes';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'user_id', 'motivo', 'solicitud', 'justificacion', 'semestre', 'user_name'
    ];
}
