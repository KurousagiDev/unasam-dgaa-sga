<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{

    /**
     * Devuelve los usuarios de este rol.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany(\App\User::class);
    }

    /**
     * 1.- Bienestar
     * 2.- Director Departamento
     * 3.- Director Escuela
     * 100.- Administrador
     */
}
