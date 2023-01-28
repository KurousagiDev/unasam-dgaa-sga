<?php

namespace Tesoreria\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CriterioPago extends Model
{
    protected $table = 'sga.tesoreria_criterios_pago';
    protected $connection = 'sqlsrv';

    protected $fillable = [
    ];

    protected $casts = [
    ];
}
