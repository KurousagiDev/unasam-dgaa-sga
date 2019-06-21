<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class BaseLegal extends Model
{
    protected $table = 'plan_curricular.bases_legales';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'nombre','plan_estudios_id'
    ];
}
