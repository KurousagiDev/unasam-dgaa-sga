<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Mision extends Model
{
    protected $table = 'plan_curricular.mision';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion_mision'
    ];
}
