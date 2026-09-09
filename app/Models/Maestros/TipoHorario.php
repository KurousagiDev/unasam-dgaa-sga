<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class TipoHorario extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'TipoHorario';
    public $timestamps = false;

    /** Fields */
    protected $fillable = [
        'TipoHorario',
        'Descripcion',
        'Activo'
    ];
    /**
     * The database primary key value.
     *
     * @var string
     */
    protected $primaryKey = 'TipoHorario';

    protected $casts = [
        'TipoHorario' => 'string'
    ];
}
