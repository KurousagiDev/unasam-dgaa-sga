<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $table = 'inscripciones';
    protected $fillable = [
        'institucion', 'numero'
    ];

    public function personas()
    {
        return $this->hasMany(InscripcionPersona::class);
    }
}
