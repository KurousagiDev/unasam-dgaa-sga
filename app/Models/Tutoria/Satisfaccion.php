<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Satisfaccion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.satisfacciones';

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
