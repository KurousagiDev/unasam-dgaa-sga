<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NotaAudit extends Model
{
    use SoftDeletes;

    protected $connection = 'sqlsrv';
    protected $table = 'sga.notas';
    protected $fillable = [
        'alumno_id', 'valor', 'formula_id', 'curso_programado_id', 'usuario_id', 'variable', 'tipo', 'batch', 'device', 'ip'
    ];

    protected $casts = [
        'nombre_alumno' => 'string',
        'created_at' => 'string',
    ];

    protected $dates = ['deleted_at'];

    //Date format
    protected $dateFormat = 'Y-m-d H:i:s';


    /*
        public function formula()
        {
            return $this->belongsTo(Formula::class);
        }

        public function sustitutorio()
        {
            return $this->hasOne(Sustitutorio::class);
        }

        public function alumno()
        {
            return $this->belongsTo(Alumno::class, 'alumno', 'alumno');
        }
    */
}
