<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'supervisiones.categorias';
    protected $connection = 'sqlsrv';

    public function preguntas ()
    {
        return $this->hasMany(Pregunta::class);
    }
}
