<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RenovacionDatosMoviles extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.renovacion_datos_moviles';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'ubigeo_id', 'direccion', 'centro_poblado', 'cacerio', 'aahh', 'claro', 'movistar', 'bitel', 'entel', 'cobertura', 'nivel_satisfacion', 'usuario_id', 'usuario_type'
    ];

    public function ubigeo ()
    {
        return $this->belongsTo(Ubigeo::class);
    }
}
