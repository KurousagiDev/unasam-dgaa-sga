<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ModalidadIngreso extends Model
{
    protected $table = 'ModalidadIngreso';
    protected $connection = 'sqlsrv';

    protected $casts = [
        'id' => 'string'
    ];
}
