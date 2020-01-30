<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Tutorado extends Model
{
    protected $table = 'tutoria.tutorados';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'tutor_id'
    ];
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function fichas()
    {
        return $this->hasMany(Ficha::class);
    }

    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class);
    }

    public function informes()
    {
        return $this->hasMany(Informe::class);
    }

    public function alumno()
    {
        return $this->belongsTo(\App\Alumno::class, 'alumno_id', 'id');
    }

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }
}
