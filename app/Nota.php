<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    protected $fillable = [
        'alumno', 'valor', 'formula_id'
    ];

    public function formula()
    {
        return $this->belongsTo(\App\Formula::class);
    }

    public function alumno()
    {
        return $this->belongsTo(\App\Alumno::class, 'alumno', 'alumno');
    }
}
