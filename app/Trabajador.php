<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Trabajador extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Trabajador';
    protected $primaryKey = 'Trabajador';
    public $timestamps = false;


}
