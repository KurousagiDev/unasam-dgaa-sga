<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class Lugar extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Lugar';
    public $timestamps = false;


    /** Fields */
    protected $fillable = [
        'Lugar',
        'Descripcion',
        'Activo'
    ];
    /**
     * The database primary key value.
     *
     * @var string
     */
    protected $primaryKey = 'Lugar';

    protected $casts = [
        'Lugar' => 'string'
    ];
}
