<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecomendacionSilabo extends Model
{
    use SoftDeletes;
    protected $table = 'sga.recomendacion_silabo_competencias';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected $fillable = [
        'problema', 'solucion', 'CursoProgramado', 'usuario_id', 'usuario_type'
    ];
}
