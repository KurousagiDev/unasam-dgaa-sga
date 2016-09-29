<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permiso extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'nombre', 'descripcion', 'permitido'
    ];

    protected $casts = [
        'nombre' => 'string',
        'descripcion' => 'string',
        'permitido' => 'boolean'
    ];

    /**
     * Los roles a los que corresponde este permiso
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'permiso_role')->withPivot('permitido')->withTimestamps();
    }


    /**
     * Introduce los datos correspondientes
     */

    public function populatePermisos()
    {
        $permisos = [
            ['nombre' => 'ficha_bienestar_alumno', 'descripcion' => 'Ver fichas socioeconómicas de bienestar universitario'],
            ['nombre' => 'edit_ficha_bienestar_alumno', 'descripcion' => 'Modificar fichas socioeconómicas de bienestar universitario']
        ];
        $this->whereIn('nombre', array_pluck($permisos, 'nombre'))->delete();
        $this->insert($permisos);

        return 'Completado';
    }
}
