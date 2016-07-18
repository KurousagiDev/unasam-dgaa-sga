<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    //protected $table = 'notas2';

    protected $fillable = [
        'alumno', 'valor', 'formula_id', 'curso_programado_id', 'modificado', 'modificable_hasta'
    ];

    protected $casts = [
        'nombre_alumno' => 'string'
    ];

    protected $dates = ['deleted_at'];

    public function formula()
    {
        return $this->belongsTo(\App\Formula::class);
    }

    public function alumno()
    {
        return $this->belongsTo(\App\Alumno::class, 'alumno', 'alumno');
    }
}
