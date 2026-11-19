<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Certificado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Certificado';
    protected $primaryKey = 'Certificado';

    public $timestamps = false;

    protected $fillable = [
        'TipoCertificado',
        'Numero',
        'Alumno',
        'Escuela',
        'Curricula',
        'Curso',
        'Nombre',
        'NumeroCreditos',
        'TipoAprobado',
        'Semestre',
        'Promedio',
        'Resolucion',
        'FechaEmision',
        'Usuario',
        'Fecha',
        'Estacion',
    ];

    protected $dates = [
        // FechaEmision, Fecha — sqlsrv datetime con milisegundos
    ];

    protected $casts = [
        'Certificado' => 'integer',
        'TipoCertificado' => 'string',
        'Numero' => 'string',
        'Alumno' => 'string',
        'Escuela' => 'string',
        'Curricula' => 'string',
        'Curso' => 'string',
        'Nombre' => 'string',
        'NumeroCreditos' => 'integer',
        'TipoAprobado' => 'string',
        'Semestre' => 'string',
        'Promedio' => 'integer',
        'Resolucion' => 'string',
        'Usuario' => 'string',
        'Estacion' => 'string',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'Alumno', 'alumno');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'Escuela', 'escuela_id');
    }

    public function semestre()
    {
        return $this->belongsTo(Semestre::class, 'Semestre', 'Semestre');
    }
}
