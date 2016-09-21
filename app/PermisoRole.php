<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PermisoRole extends Model
{

    protected $table = ['permiso_role'];
    protected $fillable = [
        'role_id', 'permiso_id', 'permitido'
    ];
}
