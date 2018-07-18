<?php

namespace App\Models\Alumno;

use Illuminate\Database\Eloquent\Model;

class DetalleEstado extends Model
{
    protected $table = 'sga.estados';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'nombre', 'descripcion'
    ];

    protected $hidden = ['created_at', 'updated_at'];

}
