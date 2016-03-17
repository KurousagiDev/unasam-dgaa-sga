<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SaludFamiliar extends Model
{
    protected $table = 'salud_familiar';

    protected $fillable = [
    'parentesco', 'enfermedad', 'lugar_atencion', 'gastos_tratamiento'
    ];
}
