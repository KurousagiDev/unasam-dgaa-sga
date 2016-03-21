<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Alumno extends Authenticatable
{
    public $incrementing = false;

    protected $casts = [
        'id' => 'string',
        'escuela_id' => 'string'
    ];


    protected $dates = [
        'fecha_nacimiento'
    ];

    /**
     * Formatea la fecha de nacimiento en una petición.
     *
     * @param $value
     * @return string
     */
    public function getFechaNacimientoAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    /**
     * Formatea la fecha de nacimiento en su ingreso a la BD;
     *
     * @param $value
     */
    public function setFechaNacimientoAttribute ($value)
    {
        $this->attributes['fecha_nacimiento'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    /**
     * Retorna la escuela del estudiante
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function escuela()
    {
        return $this->belongsTo(\App\Escuela::class);
    }

    /**
     * Retorna las fichas socioeconomicas el estudiante.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function fichas()
    {
        return $this->hasMany(\App\Ficha::class);
    }

    /**
     * Formatea el apellido paterno del alumno en una petición.
     *
     * @param $value
     * @return string
     */
    public function getApellidoPaternoAttribute($value)
    {
        return ucfirst(strtolower($value));
    }

    /**
     * Formatea el apellido materno del alumno en una petición.
     *
     * @param $value
     * @return string
     */
    public function getApellidoMaternoAttribute($value)
    {
        return ucfirst(strtolower($value));
    }

    /**
     * Formatea los nombres del alumno en una petición.
     *
     * @param $value
     * @return string
     */
    public function getNombreAttribute($value)
    {
        return ucwords(strtolower($value));
    }
}
