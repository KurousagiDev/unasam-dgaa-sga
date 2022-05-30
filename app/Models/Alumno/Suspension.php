<?php

namespace App\Models\Alumno;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Suspension extends Model
{
    protected $table = 'sga.suspensiones';
    protected $connection = 'sqlsrv';

    protected $casts = [
        'suspendido' => 'boolean',
        'reconsiderado' => 'boolean',
        'separado' => 'boolean'
    ];

    protected $fillable = [
        'alumno_id', 'suspendido', 'separado', 'semestre_suspension', 'reconsiderado', 'semestre_reincorporacion', 'semestre_reconsideracion'
    ];

    

    protected $hidden = [
        'created_at', 'updated_at'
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
