<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CursoIntegrado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CursoIntegrado';
    protected $primaryKey = 'CursoIntegrado';
    public $timestamps = false;

    protected $fillable = [
        'Sede',
        'Escuela',
        'Curricula',
        'Curso',
        'Semestre',
        'Seccion',
        'CursoIntegrado',
        'Sedei',
        'Escuelai',
        'Curriculai',
        'Cursoi',
        'Semestrei',
        'Seccioni',
        'totalpadre',
        'totalhijo',
    ];

    protected $casts = [
        'Sede' => 'string',
        'Escuela' => 'string',
        'Curricula' => 'string',
        'Curso' => 'string',
        'Semestre' => 'string',
        'Seccion' => 'string',
        'CursoIntegrado' => 'integer',
        'Sedei' => 'string',
        'Escuelai' => 'string',
        'Curriculai' => 'string',
        'Cursoi' => 'string',
        'Semestrei' => 'string',
        'Seccioni' => 'string',
        'totalpadre' => 'integer',
        'totalhijo' => 'integer',
    ];
}
