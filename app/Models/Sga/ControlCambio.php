<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class ControlCambio extends Model
{
    protected $table = 'plan_curricular.control_cambios';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'version','aprobo','fecha_aprobacion','descripcion','instrumento', 'plan_estudios_id'
    ];
}
