<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RevisionFormula extends Model
{
    protected $fillable = [
        'user', 'curso_programado_id', 'trabajador', 'completado', 'revisado', 'comentario'
    ];
}
