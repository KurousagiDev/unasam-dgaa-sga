<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Titulo extends Model
{
    protected $table = 'docente_titulos';

    protected $fillable = [
        'nivel', 'estudios_concluidos', 'graduado', 'titulo', 'mencion', 'universidad_titulo', 'pais_titulo', 'anio_graduacion'
    ];
}
