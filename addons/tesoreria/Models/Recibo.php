<?php

namespace Tesoreria\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Recibo extends Model
{
    protected $table = 'recibos';
    protected $connection = 'tesoreria';

    protected $fillable = [
    ];

    protected $casts = [
        'anulado' => 'boolean'
    ];
}
