<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Formula extends Model
{
    protected $fillable = [
        'curso_programado_id', 'variable', 'peso', 'descripcion', 'tipo', 'variable_id', 'fecha_programada', 'id', 'valor','nota'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $dates = [
        'modificable_hasta'
    ];

    public function cursoprogramado()
    {
        return $this->belongsTo(\App\CursoProgramado::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function notas()
    {
        return $this->hasMany(\App\Nota::class);
    }

    public function notaAlumno($alumno)
    {
        return $this->hasMany(\App\Nota::class)->where('alumno', $alumno);
    }


    /**
     * Formatea fechas para su salida de la BD
     */
    public function setFechaProgramadaAttribute($value)
    {
        $this->attributes['fecha_programada'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }


    public function getFechaProgramadaAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }
}
