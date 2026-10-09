<?php

namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;

class NotaIngresada extends Model
{
    protected $table = 'audit.notas_ingresadas';
    protected $connection = 'sqlsrv';
    public $timestamps = false;

    protected $fillable = [
        'curso_programado_id',
        'usuario_id',
        'usuario_type',
        'fecha',
        'ip',
        'device',
    ];
}
