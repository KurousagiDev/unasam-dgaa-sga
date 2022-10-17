<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActualizacionPerfil extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.actualizacion_perfil';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'usuario_id', 'usuario_type',
        'dni', 'apellido_paterno',
        'apellido_materno', 'nombres',
        'direccion', 'ubigeo',
        'fecha_nacimiento', 'email',
        'email_institucional', 'imagen_dni',
    ];

    protected $casts = [
        'descargable' => 'boolean'
    ];

    public function scopeDescargables($q)
    {
        return $q->where('descargable', true);
    }
}
