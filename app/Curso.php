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
        'Curso', 'Nombre', 'Ciclo', 'TipoCurso', 'NumeroCreditos', 'ciclo'
    ];

    /*
       public function ciclo()
       {
           return $this->hasOne('App\Ciclo', 'Ciclo', 'Ciclo');
       }
   */
}
