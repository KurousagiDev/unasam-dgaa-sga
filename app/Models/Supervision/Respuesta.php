<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Respuesta extends Model
{
    use SoftDeletes;
    protected $table = 'supervisiones.respuestas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        's07_id', 'alternativa_id', 'pregunta_id', 'cantidad', 'memos_emitidos', 'formato_id', 'formato_type'
    ];
}
