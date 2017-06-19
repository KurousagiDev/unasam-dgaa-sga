<?php

namespace App\Models\Alumno;

use App\Alumno;
use App\Escuela;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dni extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'alumno_id', 'semestre', 'slug', 'escuela_id', 'revisado', 'validado'
    ];

    protected $casts = [
        'revisado' => 'boolean',
        'validado' => 'boolean'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'alumno');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class);
    }
}
