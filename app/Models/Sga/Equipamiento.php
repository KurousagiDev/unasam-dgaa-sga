<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Equipamiento extends Model
{
    protected $table = 'plan_curricular.equipamiento';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'infraestructura_id'
    ];
}
