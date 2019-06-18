<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class PerfilDocente extends Model
{
    protected $table = 'plan_curricular.perfil_docentes';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'plan_estudios_id'
    ];
}
