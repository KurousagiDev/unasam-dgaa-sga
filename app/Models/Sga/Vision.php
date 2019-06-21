<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Vision extends Model
{
    protected $table = 'plan_curricular.vision';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion_vision'
    ];
}
