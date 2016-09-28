<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'codigo', 'descripcion'
    ];
    protected $casts = [
        'permisos.pivot.permitido' => 'boolean',
        'permiso.pivot.permitido' => 'boolean'
    ];

    /**
     * Devuelve los usuarios de este rol.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Devuelve los permisos que tiene este rol.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class)->withPivot('permitido')->withTimestamps();
    }


    public function hasAccess($permiso)
    {
        $tienePermiso = $this->permisos()->where('nombre', $permiso)->first()->pivot->permitido == 1;
        $permisoDefinido = $this->permisos->contains('nombre', $permiso);

        if (!$permisoDefinido) {
            return false;
        }

        return $permisoDefinido && $tienePermiso;
    }
    /**
     * 1.- Bienestar
     * 2.- Director Departamento
     * 3.- Director Escuela
     * 4.- Personal de OGE
     * 100.- Administrador
     */


}
