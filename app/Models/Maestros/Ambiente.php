<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class Ambiente extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Ambiente';
    public $timestamps = false;

    /**
     * The database primary key value.
     *
     * @var string
     */
    protected $primaryKey = 'Ambiente';

    protected $casts = [
        'Ambiente' => 'string'
    ];
}
