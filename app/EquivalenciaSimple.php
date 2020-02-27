<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EquivalenciaSimple extends Model
{
    protected $connection = 'sqlrv';
    protected $table = 'EquivalenciaSimple';

    protected $guarded = ['id'];

    public $timestamps = false;
}
