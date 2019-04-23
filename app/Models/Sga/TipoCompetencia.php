<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class TipoCompetencia extends Model
{
    protected $table = 'sga.tipo_competencias';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'descripcion'
    ];

    protected $hidden = [
        'created_at','updated_at'
    ];
}
