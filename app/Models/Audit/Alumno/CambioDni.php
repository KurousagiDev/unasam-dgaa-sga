<?php

namespace App\Models\Audit\Alumno;

use Illuminate\Database\Eloquent\Model;

class CambioDni extends Model
{
    protected $table = 'audit.alumno_cambios_dni';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'dni_original', 'dni_nuevo', 'alumno_id', 'user_id', 'user_type'
    ];
}
