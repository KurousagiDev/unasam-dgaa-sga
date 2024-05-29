<?php

namespace App\Models;

use App\Curso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrabajadorSemestre extends Model
{
  //  use SoftDeletes;

    protected $table = 'sga.semestre_trabajador';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'trabajador_id', 'semestre_id'
    ];

}
