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
     * Devuelve los permisos que tiene este rol.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class);
    }


    public function hasAccess($permiso)
    {
        return $this->permisos->contains('nombre', $permiso);
    }
    /**
     * 1.- Bienestar
     * 2.- Director Departamento
     * 3.- Director Escuela
     * 4.- Personal de OGE
     * 100.- Administrador
     */


}
