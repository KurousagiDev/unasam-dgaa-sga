<?php

namespace App\Models\Alumno;

use App\Models\Sga\Constancia;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Matricula extends Model
{
    use SoftDeletes;

    protected $table = 'sga.matriculas';
    protected $connection = 'sqlsrv';

    protected $casts = [
        'validado' => 'boolean',
        'verificado' => 'boolean',
        'exonerado' => 'boolean'
    ];

    protected $fillable = [
        'validado', 'verificado', 'validador_id', 'validador_type',  'verificador_id', 'verificador_type', 'fecha_validacion',
        'semestre', 'exonerado', 'uuid', 'constancia_id', 'cursos'
    ];

    /*
        protected $dates = [
            'fecha_validacion', 'fecha_verificacion'
        ];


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

    public function constancia()
    {
        return $this->belongsTo(Constancia::class);
    }
}
