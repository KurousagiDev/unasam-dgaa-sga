<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Titulo extends Model
{
    protected $table = 'docente_titulos';

    protected $casts = [
        'estudios_concluidos' =>  'boolean',
        'graduado' =>  'boolean'
    ];
    protected $fillable = [
        'nivel', 'estudios_concluidos', 'graduado', 'titulo', 'mencion', 'universidad_titulo', 'pais_titulo', 'anio_graduacion',
        // Campos usados por el formulario nifty3 (create/copy/edit)
        'denominacion', 'universidad', 'ano',
    ];
}
