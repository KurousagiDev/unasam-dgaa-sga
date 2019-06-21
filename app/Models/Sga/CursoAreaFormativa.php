<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class CursoAreaFormativa extends Model
{
    protected $table = 'sga.curso_area_formativa';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'nombre'
    ];
}
