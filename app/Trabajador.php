<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Trabajador extends Authenticatable
{
    protected $connection = 'sqlsrv';
    protected $table = 'Trabajador';
    protected $primaryKey = 'Trabajador';
    public $timestamps = false;

    protected $casts = [
        'Trabajador' => 'string'
    ];


}
