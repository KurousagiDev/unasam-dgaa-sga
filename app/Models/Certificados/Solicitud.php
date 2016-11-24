<?php

namespace App\Models\Certificados;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = 'solicitudes';

    public function numeroSolicitud()
    {
        return sprintf('%09d', $this->id);
    }
}
