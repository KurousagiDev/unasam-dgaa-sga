<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocenteConfirmacionCorreo extends Model
{
    protected $table = 'sga.docente_confirmacion_correos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'docente_id',
        'codigo',
        'confirmado',
        'email',
        'valido_hasta'
    ];

    protected $casts = [
        'confirmado' => 'boolean',
    ];

    protected $dates = [
        'valido_hasta'
    ];

    public function docente()
    {
        return $this->belongsTo(Trabajador::class, 'docente_id', 'Trabajador');
    }
}

