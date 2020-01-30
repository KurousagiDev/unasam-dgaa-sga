<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class RazonEstudio extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.razones_estudio';
    protected $hidden = [
        'created_at', 'updated_at'
    ];

}
