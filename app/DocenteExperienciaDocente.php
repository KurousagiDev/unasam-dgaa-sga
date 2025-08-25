<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocenteExperienciaDocente extends Model
{
    protected $table = 'docente_experiencias_docente';

    protected $fillable = [
        'docente_id', 'institucion', 'categoria', 'regimen', 'cursos', 'inicio', 'fin'
    ];

    protected $dates = [
        'inicio', 'fin', 'created_at', 'updated_at'
    ];

    public function docente()
    {
        return $this->belongsTo('App\Docente');
    }
}
