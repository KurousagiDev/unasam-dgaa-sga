<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluacionRecursosDigitales extends Model
{
    use SoftDeletes;
    protected $connection = 'sqlsrv';
    protected $table = 'sga.evaluacion_recursos_digitales';

    protected $fillable = [
        'descripcion_didactica', 'calidad_contenidos', 'interactividad', 'motivacion', 'capacidad_aprendizaje', 'formato', 'usuario_id', 'usuario_type', 'curso_programado_id'
    ];
}
