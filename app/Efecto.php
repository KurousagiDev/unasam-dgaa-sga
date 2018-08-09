<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Efecto extends Model
{
    protected $connection = 'sqlsrv';
    public $timestamps = false;
    protected $table = 'objetividad.efecto';
    protected $fillable = ['efecto'];
    protected $guarded = ['id'];
    protected $primaryKey='id';
}
