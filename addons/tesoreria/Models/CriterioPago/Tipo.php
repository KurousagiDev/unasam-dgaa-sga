<?php

namespace Tesoreria\Models\CriterioPago;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tesoreria\Models\CriterioPago;

class Tipo extends Model
{
    protected $table = 'sga.tesoreria_criterios_pago_tipos';
    protected $connection = 'sqlsrv';

    protected $fillable = [];

    protected $casts = [];

    public function criterios()
    {
        return $this->hasMany(CriterioPago::class);
    }
}
