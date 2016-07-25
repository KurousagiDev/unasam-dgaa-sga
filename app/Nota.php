<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nota extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'alumno', 'valor', 'formula_id', 'curso_programado_id', 'modificado', 'modificable_hasta'
    ];

    protected $casts = [
        'nombre_alumno' => 'string'
    ];

    protected $dates = ['deleted_at'];

    public function formula()
    {
        return $this->belongsTo(Formula::class);
    }

    public function sustitutorio()
    {
        return $this->hasOne(Sustitutorio::class);
    }

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno', 'alumno');
    }
}
