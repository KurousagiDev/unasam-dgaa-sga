<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Horario extends Model
{
    use SoftDeletes;

    protected $table = 'sga.horarios';
    protected $connection = 'sqlsrv';

    //protected $dateFormat = 'Y-d-m H:i:s';

    protected $fillable = [
        'semestre', 'validado', 'validador_id', 'validador_type', 'fecha_validacion', 'snapshot'
    ];

    protected $casts = [
        'validado' => 'boolean'
    ];

    /*
    protected $dates = [
        'fecha_validacion'
    ];
*/
    /**
     * Relaciones
     */

    public function validador()
    {
        return $this->morphTo();
    }
}
