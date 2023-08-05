<?php

namespace App\Models\Certificados;

use App\Models\Posgrado\Alumno;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificado extends Model
{
    use SoftDeletes;

    protected $table = 'certificados.certificados';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'numero', 'cursos', 'alumno_id', 'uuid', 'tipo', 'nivel', 'anio'
    ];

    protected $dates = [
    ];

    protected $casts = [
        'numero' => 'integer',
        'cursos' => 'integer'
    ];

    protected $hidden = [
        'created_at','updated_at','deleted_at'
    ];

    public function alumno()
    {
        return $this->belongsTo(\App\Alumno::class, 'alumno_id', 'id');
    }  
    
    public function alumnopg()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'id');
    }
}
