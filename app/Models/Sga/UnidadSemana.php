<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class UnidadSemana extends Model
{
    protected $table = 'sga.unidad_semanas';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'semana', 'saber', 'saberHacer', 'saberSer', 'actividad', 'recurso','unidad_id'
    ];

    protected $hidden=[
        'created_at','updated_at'
    ];


    public function unidad(){
        return $this->belongsTo(Unidad::class);
    }
}
