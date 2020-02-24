<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class AsignaturaIntegrada extends Model
{
    protected $table = 'plan_curricular.asignaturas_integradas';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion'
    ];
}
