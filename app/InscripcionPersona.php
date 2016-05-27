<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InscripcionPersona extends Model
{
    protected $table = 'inscripcion_personas';

    protected $fillable = [
        'nombre', 'celular', 'correo', 'numero', 'anexo', 'cargo', 'tipo'
    ];
}
