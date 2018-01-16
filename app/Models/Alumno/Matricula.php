<?php

namespace App\Models\Alumno;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $table = 'sga.matriculas';
    protected $connection = 'sqlsrv';

    protected $casts = [
        'validado' => 'boolean',
        'verificado' => 'boolean'
    ];

    protected $fillable = [
        'validado', 'verificado', 'verificador_id', 'verificador_type', 'fecha_verificacion', 'semestre'
    ];

    /*
        protected $dates = [
            'fecha_validacion', 'fecha_verificacion'
        ];

        protected $dateFormat = 'Y-d-m H:i:s.u';

        */
    public function validador()
    {
        return $this->morphTo();
    }

    public function verificador()
    {
        return $this->morphTo();
    }


    public function getFechaValidacionAttribute($value)
    {
        return $value;
        // return Carbon::createFromFormat('Y-d-m H:i:s', $value)->format('d/m/Y H:i:s');
    }

    public function getFechaVerificacionAttribute($value)
    {
        return $value;
        // return Carbon::createFromFormat('Y-d-m H:i:s', $value)->format('d/m/Y H:i:s');
    }
}
