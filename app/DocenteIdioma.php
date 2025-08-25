<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocenteIdioma extends Model
{
    protected $table = 'docente_idiomas';

    protected $fillable = [
        'lugar','nivel','idioma'
    ];
}
