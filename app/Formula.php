<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Formula extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'curso_programado_id', 'variable', 'peso', 'descripcion', 'tipo', 'variable_id', 'fecha_programada', 'id',
        'valor', 'nota', 'sustituible'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $dates = [
        'modificable_hasta'
    ];
    protected $appends = [
        'es_en_el_futuro'
    ];

    protected $casts = [
        'modificado' => 'boolean',
        'sustituible' => 'boolean'
    ];

    /**
     * Boot.
     * Itera softDeletes en las tablas hijo.
     */
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($formula) {
            foreach ($formula->notas()->get() as $nota) {
                $nota->delete();
            }
        });
    }


    public function getEsEnElFuturoAttribute()
    {
        return Carbon::createFromFormat('d/m/Y', $this->fecha_programada)->isFuture();
    }


    public function cursoprogramado()
    {
        return $this->belongsTo(\App\CursoProgramado::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function notas()
    {
        return $this->hasMany(\App\Nota::class);
    }
    public function notas_ingresadas()
    {
        return $this->hasMany(\App\Nota::class)->where('valor', '!=', '21');
    }

    public function notaAlumno()
    {
        return $this->hasOne(Nota::class);
    }

    public function nota($alumno)
    {
        return $this->hasOne(\App\Nota::class)->where('alumno', $alumno);
    }

    public function detalles()
    {
        return $this->hasMany(Formula::class, 'variable_id');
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
