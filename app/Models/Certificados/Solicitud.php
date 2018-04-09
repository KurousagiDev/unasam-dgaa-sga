<?php

namespace App\Models\Certificados;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Solicitud extends Model
{
    use SoftDeletes;

    protected $table = 'certificados.solicitudes';
    protected $connection = 'sqlsrv';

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
}
