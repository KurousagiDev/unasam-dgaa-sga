<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    protected $table = 'sga.unidades';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'nombreUnidad', 'numeroUnidad', 'indicador', 'procedimiento', 'instrumento', 'peso','silabo_id',
        'evidencia'
    ];

    protected $hidden=[
        'created_at','updated_at'
    ];

    public function silabo(){
        return $this->hasMany(Silabo::class);
    }

    public function unidad_semanas(){
        return $this->hasMany(UnidadSemana::class);
    }

    public function semanas(){
        return $this->hasMany(UnidadSemana::class);
    }
}
