<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Valoracion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.valoraciones';

    public function preguntas()
    {
        return $this->belongsToMany(Preguntas::class, 'tutoria.pregunta_valoracion');
    }
}
