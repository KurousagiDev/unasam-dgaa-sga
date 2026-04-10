<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EquivalenciaDoble extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'EquivalenciaDoble';

    protected $fillable = [
        'Escuela',
        'Curricula',
        'Curso',
        'CurriculaDos1',
        'CursoDos1',
        'CurriculaDos2',
        'CursoDos2'
    ];

    protected $casts = [
        'Escuela' => 'string',
        'Curricula' => 'string',
        'Curso' => 'string',
        'CurriculaDos1' => 'string',
        'CursoDos1' => 'string',
        'CurriculaDos2' => 'string',
        'CursoDos2' => 'string',
    ];

    public $timestamps = false;
}
