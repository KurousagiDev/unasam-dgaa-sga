<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DepartamentoAcademico extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'DepartamentoAcademico';
    protected $primaryKey = 'DepartamentoAcademico';
    public $timestamps = false;


}
