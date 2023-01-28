<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    protected $table = 'evaluaciones.preguntas';
    protected $connection = 'sqlsrv';

    public function alternativas()
    {
        return $this->hasMany(Alternativa::class);
    }

    public function categoria ()
    {
        return $this->belongsTo(Categoria::class);
    }
}
