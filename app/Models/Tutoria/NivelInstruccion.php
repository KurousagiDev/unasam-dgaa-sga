<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class NivelInstruccion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.niveles_instruccion';
    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
