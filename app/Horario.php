<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Horario';
    protected $primaryKey = 'Horario';
    public $timestamps = false;
}
