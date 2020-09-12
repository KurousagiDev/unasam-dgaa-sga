<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EntregaDatosMoviles extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.entrega_datos_moviles';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'departamento_id', 'provincia_id', 'distrito_id', 'localidad', 'direccion', 'claro', 'movistar', 'bitel', 'entel', 'cobertura', 'usuario_id', 'usuario_type'
    ];
}
