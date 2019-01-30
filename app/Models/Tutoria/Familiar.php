<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Familiar extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.familiares';

    protected $fillable = [
        'nivel_instruccion_id', 'nombre_familiar', 'telefono', 'vivo'
    ];

    public function idiomas()
    {
        return $this->belongsToMany(Idioma::class, 'tutoria.familiar_idioma', 'familiar_id', 'idioma_id');
    }

    public function nivel_instruccion()
    {
        return $this->hasOne(NivelInstruccion::class, 'id', 'nivel_instruccion_id');
    }
}
