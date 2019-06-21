<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class RecursoDidactico extends Model
{
    protected $table = 'plan_curricular.recursos_didacticos';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'cantidad', 'descripcion','plan_estudios_id'
    ];
}
