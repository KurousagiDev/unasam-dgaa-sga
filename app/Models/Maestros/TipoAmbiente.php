<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class TipoAmbiente extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'TipoAmbiente';
    public $timestamps = false;

    /**
     * The database primary key value.
     *
     * @var string
     */
    protected $primaryKey = 'TipoAmbiente';
}
