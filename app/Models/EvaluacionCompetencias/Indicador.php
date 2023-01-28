<?php

namespace App\Models\EvaluacionCompetencias;

use Illuminate\Database\Eloquent\Model;

class Indicador extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'sga.indicadores_competencias';

    protected $fillable = [
        'nombre', 'numero', 'curso_programado_id'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function notas ()
    {
        return $this->hasMany(Nota::class);
    }
}
