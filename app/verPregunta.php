<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class verPregunta extends Model
{
    protected $connection = 'sqlsrv';
    public $timestamps = false;
    protected $table = 'objetividad.verPregunta';
    protected $fillable = ['PREGUNTA'];
    protected $guarded = ['id'];
    protected $primaryKey='id';
}
