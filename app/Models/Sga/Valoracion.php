<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Valoracion extends Model
{
    protected $table = 'plan_curricular.valoraciones';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'calificacion','observaciones','variable_id'
    ];
}
