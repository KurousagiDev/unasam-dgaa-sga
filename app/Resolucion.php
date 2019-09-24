<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Resolucion extends Model
{
    protected $fillable = [
        'motivo', 'fecha_resolucion', 'numero_resolucion', 'descripcion', 'alumnos', 'ejecutado', 'fecha_ejecucion', 'semestre'
    ];

    protected $dates = [
        'fecha_resolucion', 'fecha_ejecucion'
    ];

    protected $casts = [
        'ejecutado' => 'boolean'
    ];

    public function getAlumnosAttribute($value)
    {
        return collect(json_decode($value));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
