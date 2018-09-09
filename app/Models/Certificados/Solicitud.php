<?php

namespace App\Models\Certificados;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Solicitud extends Model
{
    use SoftDeletes;

    protected $table = 'certificados.solicitudes';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'solicitante_id', 'solicitante_type', 'semestre', 'monto', 'cantidad', 'fecha', 'estado', 'tipo_id', 'excepcionalidad_id'
    ];

    public function numeroSolicitud()
    {
        return sprintf('%09d', $this->id);
    }

    /**
     * Obtener el tipo de certificado solicitado
     */
    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }

    public function excepcionalidad ()
    {
        return $this->belongsTo(Excepcionalidad::class);
    }
}
