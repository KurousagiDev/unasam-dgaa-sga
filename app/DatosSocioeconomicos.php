<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DatosSocioeconomicos extends Model
{
    protected $table = 'datos_socioeconomicos';

    protected $guarded = [
        'id'
    ];

    public function  modalidad()
    {
        return $this->belongsTo(\App\Modalidad::class);
    }

    public function distrito()
    {
        return $this->belongsTo(\App\Distrito::class);
    }
    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    /**
     * Formatea la fecha de ingreso a la universidad en su ingreso a la BD;
     *
     * @param $value
     */
    public function setFechaIngresoUniversidadAttribute($value)
    {
      //  $this->attributes['fecha_ingreso_universidad'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    /**
     * Formatea la fecha de ingreso al comedor en su ingreso a la BD;
     *
     * @param $value
     */
    public function setFechaIngresoComedorAttribute($value)
    {
        if ($value) {
       //     $this->attributes['fecha_ingreso_comedor'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
        }
    }
}
