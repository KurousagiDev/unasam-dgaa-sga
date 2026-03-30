<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HorarioAlt extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'HorarioAlt';
    protected $primaryKey = 'Horario';
    public $timestamps = false;
}
