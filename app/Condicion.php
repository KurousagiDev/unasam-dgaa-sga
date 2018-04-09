<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Condicion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Condicion';
    protected $primaryKey = 'Condicion';

    protected $casts = [
        'Condicion' => 'string'
    ];
}
