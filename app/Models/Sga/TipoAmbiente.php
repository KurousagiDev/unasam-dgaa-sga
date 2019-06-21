<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class TipoAmbiente extends Model
{
    protected $table = 'plan_curricular.tipo_ambiente';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion','plan_estudios_id'
    ];
    public function infraestructura(){
        return $this->hasMany(Infraestructura::class,'tipo_ambiente_id','id');
    }
}
