<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Duracion extends Model
{
    protected $table = 'sga.duraciones';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'semestre', 'fecha_inicio', 'fecha_fin'
    ];
}
