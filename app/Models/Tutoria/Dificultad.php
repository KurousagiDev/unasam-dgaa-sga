<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Dificultad extends Model
{
    protected $table = 'tutoria.dificultades';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
