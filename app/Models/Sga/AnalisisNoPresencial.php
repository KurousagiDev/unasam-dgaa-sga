<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AnalisisNoPresencial extends Model
{
    use SoftDeletes;
    protected $table = 'sga.analisis_no_presenciales';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'accesibilidad', 'adaptabilidad', 'calidad', 'disponibilidad', 'seguimiento', 'pertinencia'
    ];

    protected $casts = [
        'accesibilidad' => 'boolean',
        'adaptabilidad' => 'boolean',
        'calidad' => 'boolean',
        'disponibilidad' => 'boolean',
        'seguimiento' => 'boolean',
        'pertinencia' => 'boolean'
    ];
}
