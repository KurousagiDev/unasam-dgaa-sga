<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Curso';
    protected $primaryKey = 'Curso';
    public $timestamps = false;

    protected $casts = [
        'Curso' => 'string',
        'Ciclo' => 'string',
        'NumeroCreditos' => 'integer'
    ];

    protected $guarded = [
        'Curso', 'valor', 'ciclo', 'Mascara', 'Nombre'
    ];

    public function ciclo()
    {
        return $this->hasOne(Ciclo::class, 'Ciclo', 'Ciclo');
    }

    /**
     * Retorna la escuela del curso
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'Escuela');
    }


    public function getNombreAttribute($value)
    {
        return utf8_encode($value);
    }


}
