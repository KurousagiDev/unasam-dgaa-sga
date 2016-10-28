<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class Semestre extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $connection = 'sqlsrv';
    protected $table = 'Semestre';
    public $timestamps = false;

    /**
     * The database primary key value.
     *
     * @var string
     */
    protected $primaryKey = 'Semestre';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['Semestre', 'Descripcion', 'Activo'];

    /**
     * Casts
     */
    protected $casts = [
        'Semestre' => 'string'
    ];
}
