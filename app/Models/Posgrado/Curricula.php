<?php

namespace App\Models\Posgrado;

use Illuminate\Database\Eloquent\Model;

class Curricula extends Model
{
    protected $table = 'curriculas';
    protected $connection = 'posgrado';


    /**
     * Retorna el programa de estudio al que pertenece la curricula
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function programa()
    {
        return $this->belongsTo(Programa::class);
    }

    /**
     * Retorna los cursos que pertenecen a esta currícula
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }
}
