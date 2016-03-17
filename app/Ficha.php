<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ficha extends Model
{

    protected $fillable = [
        'observaciones', 'estado'
    ];

    public function alumno()
    {
        return $this->belongsTo(\App\Alumno::class);
    }


    public function datos_generales()
    {
        return $this->belongsTo(\App\DatosSocioeconomicos::class, 'datos_socioenomonicos_id');
    }

    public function situacion_vivienda()
    {
        return $this->belongsTo(\App\SituacionVivienda::class, 'situacion_vivienda_id');
    }

    public function situacion_economica()
    {
        return $this->belongsTo(\App\SituacionEconomica::class, 'situacion_economica_id');
    }

    public function composicion_familiar()
    {
        return $this->hasMany(\App\ComposicionFamiliar::class);
    }

    public function dependencia_economica()
    {
        return $this->hasMany(\App\DependenciaEconomica::class);
    }

    public function salud_familiar()
    {
        return $this->hasMany(\App\SaludFamiliar::class);
    }
}
