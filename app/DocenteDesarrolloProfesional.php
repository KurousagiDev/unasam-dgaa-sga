<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocenteDesarrolloProfesional extends Model
{
    protected $table = 'docente_desarrollos_profesionales';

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
