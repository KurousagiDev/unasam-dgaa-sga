<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ficha extends Model
{

    protected $fillable = [
        'observaciones', 'estado', 'datos_socioenomonicos_id', 'situacion_orfandad',
        'situacion_economica_id', 'situacion_salud_id', 'situacion_vivienda_id', 'semestre'
    ];

    public function scopeSemestre()
    {
    }

    /**
     * Retorna el alumno al que le corresponde la ficha.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function alumno()
    {
        return $this->belongsTo(\App\Alumno::class);
    }

    /**
     * Retona los datos socioeconómicos de la ficha.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function datos_generales()
    {
        return $this->belongsTo(\App\DatosSocioeconomicos::class, 'datos_socioenomonicos_id');
    }


    /**
     * Retorna la situación de la vivienda de la ficha.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function situacion_vivienda()
    {
        return $this->belongsTo(\App\SituacionVivienda::class, 'situacion_vivienda_id');
    }

    /**
     * Retorna la situación económica de la ficha.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function situacion_economica()
    {
        return $this->belongsTo(\App\SituacionEconomica::class, 'situacion_economica_id');
    }

    /**
     * Retorna la situación de salud de la ficha.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function situacion_salud()
    {
        return $this->belongsTo(\App\SituacionSalud::class, 'situacion_salud_id');
    }

    /**
     * Retorna los datos de la composición familiar registrados en la ficha.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function composicion_familiar()
    {
        return $this->hasMany(\App\ComposicionFamiliar::class);
    }

    /**
     * Retorna los datos de dependencia económica del estudiante registrados en la ficha.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function dependencia_economica()
    {
        return $this->hasMany(\App\DependenciaEconomica::class);
    }

    /**
     * Retorna los datos de la salud de los familiares del estudiante registrados en la ficha.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function salud_familiar()
    {
        return $this->hasMany(\App\SaludFamiliar::class);
    }
}
