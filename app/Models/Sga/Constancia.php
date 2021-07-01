<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Constancia extends Model
{
    protected $table = 'sga.constancias';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected $fillable = [
        'uuid', 'numero', 'codigo', 'tipo', 'receptor_id', 'receptor_type', 'emisor_id', 'emisor_type'
    ];
}
