<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Encuesta extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.encuestas';

    protected $hidden = [
        'created_at','updated_at'
    ];

    public function preguntas()
    {
        return $this->belongsToMany(Pregunta::class, 'tutoria.encuesta_pregunta');
    }
}
