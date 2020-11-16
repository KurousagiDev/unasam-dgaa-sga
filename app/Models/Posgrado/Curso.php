<?php

namespace App\Models\Posgrado;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';
    protected $connection = 'posgrado';

    /**
     * Retorna el ciclo del curso
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     *
     */
    public function ciclo()
    {
        return $this->belongsTo(Ciclo::class);
    }

}
