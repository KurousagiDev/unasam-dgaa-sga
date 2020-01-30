<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class DesarrolloPersonal extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.desarrollo_personal';

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
