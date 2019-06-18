<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class ControlDocumento extends Model
{
    protected $table = 'plan_curricular.control_documentos';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'accion','cargo','nombre','fecha', 'plan_estudios_id'
    ];
}
