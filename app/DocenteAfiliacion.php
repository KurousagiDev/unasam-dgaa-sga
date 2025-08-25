<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocenteAfiliacion extends Model
{
    protected $table = 'docente_afiliaciones';

    protected $fillable = [
        'docente_id', 'denominacion', 'institucion', 'inicio', 'fin'
    ];

    protected $dates = [
        'inicio', 'fin', 'created_at', 'updated_at'
    ];

    public function docente()
    {
        return $this->belongsTo('App\Docente');
    }
}
