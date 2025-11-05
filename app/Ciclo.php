<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ciclo extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'Ciclo';
    protected $primaryKey = 'Ciclo';

    protected $casts = [
        'Ciclo' => 'string',
        'Valor' => 'integer',
    ];

    protected $visible = [
        'Valor', 'Ciclo','Escuela','Numero','id'
    ];

}
