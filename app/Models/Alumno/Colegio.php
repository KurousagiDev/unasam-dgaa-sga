<?php

namespace App\Models\Alumno;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Colegio extends Model
{
    protected $table = 'ColegioProcedencia';
    protected $primaryKey = 'ColegioProcedencia';
    protected $connection = 'sqlsrv';

}
