<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Accion extends Model
{
    protected $connection = 'sqlsrv';
    public $timestamps = false;
    protected $table = 'objetividad.accion';
    protected $fillable = ['accion'];
    protected $guarded = ['id'];
    protected $primaryKey='id';
}
