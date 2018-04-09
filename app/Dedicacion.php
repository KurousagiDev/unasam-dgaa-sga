<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dedicacion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Dedicacion';
    protected $primaryKey = 'Dedicacion';

    protected $casts = [
        'Dedicacion' => 'string'
    ];
}
