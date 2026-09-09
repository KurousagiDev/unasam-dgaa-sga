<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class TipoAmbiente extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'TipoAmbiente';
    public $timestamps = false;

    /** Fields */
    protected $fillable = [
        'Tipoambiente',
        'Descripcion',
        'Activo'
    ];
    /**
     * The database primary key value.
     *
     * @var string
     */
    protected $primaryKey = 'Tipoambiente';

    protected $casts = [
        'Tipoambiente' => 'string'
    ];

    public function getTipoAmbienteAttribute()
    {
        return isset($this->attributes['Tipoambiente']) ? $this->attributes['Tipoambiente'] : null;
    }
}
