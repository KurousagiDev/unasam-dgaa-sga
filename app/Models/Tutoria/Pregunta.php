<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.preguntas';

    protected $hidden = [
        'created_at','updated_at'
    ];

    public function encuestas()
    {
        return $this->belongsToMany(Encuesta::class, 'tutoria.encuesta_pregunta');
    }

    public function valoraciones()
    {
        return $this->belongsToMany(Valoracion::class, 'tutoria.pregunta_valoracion');
    }
}
