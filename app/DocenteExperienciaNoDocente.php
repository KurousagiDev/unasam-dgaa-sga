<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocenteExperienciaNoDocente extends Model
{
    protected $table = 'docente_experiencias_no_docente';

    protected $fillable = [
        'docente_id', 'cargo', 'institucion', 'inicio', 'fin'
    ];

    protected $dates = [
        'inicio', 'fin', 'created_at', 'updated_at'
    ];

    public function docente()
    {
        return $this->belongsTo('App\Docente');
    }
}
