<?php

namespace Tesoreria\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    protected $table = 'personas';
    protected $connection = 'tesoreria';

    protected $fillable = [
    ];

    protected $casts = [
    ];
}
