<?php

namespace App\Models\Sga;

use App\Alumno;
use App\Models\Maestros\Semestre;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table = 'sga.vouchers';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'tipo', 'monto', 'numero', 'operacion', 'archivo', 'fecha', 'valido', 'user_id', 'user_type', 'semestre',
        'validador_id', 'validador_type', 'motivo', 'revisado', 'en_tesoreria', 'en_pagalo'
    ];

    protected $casts = [
        'en_tesoreria' => 'boolean',
        'en_pagalo' => 'boolean',
        'externo' => 'boolean',
        'revisado' => 'boolean',
        'valido' => 'boolean'
    ];

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected $appends = [
        'asignado'
    ];

    protected $dates = [
       //'fecha'
    ];

    public function getAsignadoAttribute()
    {
        return !!$this->matricula_id;
    }

    public function getExternoAttribute()
    {
        return $this->en_tesoreria;
    }


    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'alumno');
    }
    /*
    public function semestre()
    {
        return $this->belongsTo(Semestre::class, 'semestre', 'Semestre');
    }
*/
}
