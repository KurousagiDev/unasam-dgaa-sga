<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Proceso extends Model
{
    protected $table = 'sga.procesos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'nombre', 'codigo'
    ];

    protected $casts = [
        'pivot_permitido' => 'boolean'
    ];
}
