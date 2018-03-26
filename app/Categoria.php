<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Categoria';
    protected $primaryKey = 'Categoria';

    protected $casts = [
        'Categoria' => 'string'
    ];
}
