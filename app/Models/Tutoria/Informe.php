<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Informe extends Model
{
    protected $table = 'tutoria.informes';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'otros', 'recomendaciones'
    ];

    public function dificultades()
    {
        return $this->belongsToMany(Dificultad::class, 'tutoria.informe_dificultad');
    }
}
