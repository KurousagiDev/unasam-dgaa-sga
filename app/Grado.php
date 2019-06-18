<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Grado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Grado';
    protected $primaryKey = 'Grado';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion', 'activo'
    ];
    protected $casts = [
        'Grado' => 'string'
    ];
}
