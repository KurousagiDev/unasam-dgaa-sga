<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Preguntao extends Model
{
    protected $connection='sqlsrv';
    public $timestamps = false;
    protected $table = 'objetividad.preguntao';
    protected $fillable = ['id1, tipo1, id2, tipo2, estado'];
    protected $guarded = ['id'];
    protected $primaryKey='id';
}
