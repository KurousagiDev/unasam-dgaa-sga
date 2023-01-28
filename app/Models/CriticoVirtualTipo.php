<?php

namespace App\Models;

use App\Curso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CriticoVirtualTipo extends Model
{
    use SoftDeletes;

    protected $table = 'sga.criticos_virtuales_tipos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'nombre', 'descripcion'
    ];
}
