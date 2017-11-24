<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    protected $table = 'supervisiones.preguntas';
    protected $connection = 'sqlsrv';

    public function alternativas()
    {
        return $this->hasMany(Alternativa::class);
    }
}
