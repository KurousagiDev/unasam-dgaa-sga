<?php

namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;

class UsuarioIngreso extends Model
{
    protected $table = 'audit.usuario_ingresos';
    protected $connection = 'sqlsrv';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'usuario_type',
        'ip',
        'cookie',
        'nombre_usuario',
        'cliente',
        'fecha_creacion',
    ];
}
