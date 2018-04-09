<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CargoAdministrativo';
    protected $primaryKey = 'CargoAdministrativo';

    protected $casts = [
        'CargoAdministrativo' => 'string'
    ];
}
