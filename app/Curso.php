<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Curso';
    protected $primaryKey = 'Curso';
    public $timestamps = false;

    protected $casts = [
        'Curso' => 'string',
        'Ciclo' => 'string',
        'NumeroCreditos' => 'integer'
    ];

    protected $visible = [
        'Escuela', 'Curso', 'Curricula', 'Nombre'
    ];

    /*
       public function ciclo()
       {
           return $this->hasOne('App\Ciclo', 'Ciclo', 'Ciclo');
       }

    public function getCursoAttribute ($value)
    {
        return utf8_encode($value);
    }*/


}
