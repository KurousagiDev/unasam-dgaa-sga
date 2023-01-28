<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsuarioTema extends Model
{
    use SoftDeletes;

    protected $table = 'sga.usuario_tema';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected $fillable = [
        'usuario_id', 'usuario_type', 'disenio', 'color', 'modo_oscuro', 'tema', 'created_by'
    ];

    protected $casts = [
        'modo_oscuro' => 'integer'
    ];
}
