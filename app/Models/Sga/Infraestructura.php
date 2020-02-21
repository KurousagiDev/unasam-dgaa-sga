<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Infraestructura extends Model
{
    protected $table = 'plan_curricular.infraestructura';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'nombre','cantidad','capacidad','tipo_ambiente_id'
    ];

    public function mobiliario(){
        return $this->hasMany(Mobiliario::class,'infraestructura_id','id');
    }
    public function equipamiento(){
        return $this->hasMany(Equipamiento::class,'infraestructura_id','id');
    }
}
