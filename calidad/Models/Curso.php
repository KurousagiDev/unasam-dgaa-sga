<?php

namespace Calidad\Models;

use Calidad\Models\Model;

class Curso extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'calidad.cursos';

    protected $fillable = [
        'codigo', 'nombre', 'sumilla', 'creditos', 'escuela_id'
    ];

    protected $casts = [
        'escuela_id' => 'integer'
    ];

    public function escuela()
    {
        return $this->belongsTo(Escuela::class);
    }


    public function resultados ()
    {
        return $this->belongsToMany(Resultado::class, 'calidad.curso_resultado');
    }
}
