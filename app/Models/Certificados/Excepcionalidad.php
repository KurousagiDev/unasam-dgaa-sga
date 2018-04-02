<?php

namespace App\Models\Certificados;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Excepcionalidad extends Model
{
    use SoftDeletes;

    protected $table = 'certificados.excepcionalidades';
    protected $connection = 'sqlsrv';

    /**
     * Scope. Obtener solo los elementos activos.
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
