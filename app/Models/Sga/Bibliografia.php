<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Bibliografia extends Model
{
    protected $table = 'sga.bibliografias';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'autor', 'titulo', 'año', 'editorial', 'pais', 'direccionPagina','fechaConsulta','nombrePagina','silabo_id',
        'tipoReferencia','referencia','referenciaelectronica'
    ];

    protected $hidden=[
        'created_at','updated_at'
    ];
}
