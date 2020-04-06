<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FichaSalud extends Model
{
    use SoftDeletes;
    protected $table = 'sga.fichas_salud';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'docente_id', 'semestre',
        'hipertension_arterial', 'diabetes_mellitus', 'ertc', 'enfermedad_inmunologica', 'cancer', 'gestante', 'mayor_de_sesenta', 'otros',
        'user_id', 'user_type'
    ];

    protected $casts = [
        'hipertension_arterial' => 'boolean',
        'diabetes_mellitus' => 'boolean',
        'ertc' => 'boolean',
        'cancer' => 'boolean',
        'gestante' => 'boolean',
        'mayor_de_sesenta' => 'boolean'
    ];
}
