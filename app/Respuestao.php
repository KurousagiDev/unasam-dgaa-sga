<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Respuestao extends Model
{
    protected $connection='sqlsrv';
    public $timestamps = false;
    protected $table = 'objetividad.respuestao';
    protected $fillable = ['idpregunta, Rendimiento, idescala'];
    protected $guarded = ['id'];
    protected $primaryKey='id';
}

