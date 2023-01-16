<?php

namespace Tesoreria\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Precio extends Model
{
    protected $table = 'precios';
    protected $connection = 'tesoreria';

    protected $fillable = [
    ];

    protected $casts = [
    ];
}
