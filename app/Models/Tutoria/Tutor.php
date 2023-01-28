<?php

namespace App\Models\Tutoria;

use App\Trabajador;
use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.tutores';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'semestre'
    ];

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class, 'trabajador_id', 'id');
    }

    public function tutorados()
    {
        return $this->hasMany(Tutorado::class);
    }


}
