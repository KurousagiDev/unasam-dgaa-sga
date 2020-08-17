<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdaptacionNoPresencial extends Model
{
    use SoftDeletes;

    protected $table = 'sga.adaptaciones_no_presenciales';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'laboratorio', 'taller', 'centro_computo', 'sistemas_tic', 'no_sistemas_tic', 'trabajo_campo', 'virtualizable'
    ];

    protected $casts = [
        'laboratorio' => 'boolean',
        'taller' => 'boolean',
        'centro_computo' => 'boolean',
        'sistemas_tic' => 'boolean',
        'no_sistemas_tic' => 'boolean',
        'trabajo_campo' => 'boolean',
        'virtualizable' => 'boolean'
    ];
}
