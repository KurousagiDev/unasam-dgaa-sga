<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class CertificacionProgresiva extends Model
{
    protected $table = 'plan_curricular.certificacion_progresiva';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'requisitos','denominacioncertificado','periodoevaluacion','unidadresponsable','plan_estudios_id'
    ];
}
