<?php

namespace App\Models\Calidad;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Valor extends Model
{
    use SoftDeletes;
    protected $connection = 'sqlsrv';
    protected $table = 'calidad.valores';

    protected $fillable = [
        'periodo_id', 'variable_id', 'valor', 'escuela_id'
    ];

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];
}
