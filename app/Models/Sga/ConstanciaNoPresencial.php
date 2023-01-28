<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConstanciaNoPresencial extends Model
{
    use SoftDeletes;
    protected $table = 'sga.documentos_analisis_no_presencial';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'codigo', 'escuela_id'
    ];

}
