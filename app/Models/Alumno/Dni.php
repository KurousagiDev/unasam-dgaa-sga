<?php

namespace App\Models\Alumno;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dni extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'alumno_id', 'semestre', 'slug'
    ];
}
