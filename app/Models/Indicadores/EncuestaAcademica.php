<?php

namespace App\Models\Indicadores;

use Illuminate\Database\Eloquent\Model;

class EncuestaAcademica extends Model
{
    protected $table = 'indicadores.encuestas_academicas';
    protected $connection = 'sqlsrv';
}
