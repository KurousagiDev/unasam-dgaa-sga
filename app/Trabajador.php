<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Trabajador extends Authenticatable
{
    protected $connection = 'sqlsrv';
    protected $table = 'Trabajador';
    protected $primaryKey = 'Trabajador';
    public $timestamps = false;


    protected $fillable = [
        'password'
    ];

    protected $hidden = [
        'ApellidoPaterno', 'ApellidoMaterno'
    ];
    protected $casts = [
        'Trabajador' => 'string'
    ];

    public function getFechanacimientoAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function getFechaingresoAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function cursoprogramado($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(\App\CursoProgramado::class, 'TrabajadorTeoria', 'Trabajador')
                ->where('Semestre', $semestre)
                ->whereIn('tipo', ['P', 'N', 'H']);
        }

        return $this->hasMany(\App\CursoProgramado::class, 'TrabajadorTeoria', 'Trabajador');
    }

    /**
     * Retorna si el modelo es un administrador
     *
     * @return bool
     */
    public function administrador()
    {
        return false;
    }

    public function getId ()
    {
        return $this->Trabajador;
    }
}
