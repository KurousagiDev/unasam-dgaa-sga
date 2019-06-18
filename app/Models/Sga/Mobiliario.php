<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Mobiliario extends Model
{
    protected $table = 'plan_curricular.mobiliario';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'infraestructura_id'
    ];
}
