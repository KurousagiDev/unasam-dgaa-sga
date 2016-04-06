<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Trabajador extends Authenticatable
{
    protected $connection = 'sqlsrv';
    protected $table = 'Trabajador';
    protected $primaryKey = 'Trabajador';
    public $timestamps = false;

    protected $casts = [
        'Trabajador' => 'string'
    ];

    public function carga($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(\App\CargaLectiva::class, 'Trabajador', 'Trabajador')
                ->where('Semestre', $semestre);
        }

        return $this->hasMany(\App\CargaLectiva::class, 'Trabajador', 'Trabajador');
    }

    public function cursoprogramado($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(\App\CursoProgramado::class, 'Trabajador', 'Trabajador')
                ->where('Semestre', $semestre);
        }

        return $this->hasMany(\App\CursoProgramado::class, 'Trabajador', 'Trabajador');
    }

}
