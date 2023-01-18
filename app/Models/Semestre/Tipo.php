<?php

namespace App\Models\Semestre;

use Illuminate\Database\Eloquent\Model;

class Tipo extends Model
{
    protected $table = 'sga.semestre_tipos';
    protected $connection = 'sqlsrv';

    protected $fillable = [];

    protected $casts = [
        'costo_fijo' => 'boolean'
    ];
    

}
