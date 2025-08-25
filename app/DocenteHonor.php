<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocenteHonor extends Model
{
    protected $table = 'docente_honores';

    protected $fillable = [
        'docente_id', 'denominacion', 'institucion', 'fecha'
    ];

    protected $dates = [
        'fecha', 'created_at', 'updated_at'
    ];

    public function docente()
    {
        return $this->belongsTo('App\Docente');
    }
}
