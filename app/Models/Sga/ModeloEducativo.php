<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class ModeloEducativo extends Model
{
    protected $table = 'plan_curricular.modelos_educativos';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'exposicion_modelo', 'fundamentacion_modelo'
    ];

    public function competenciasgenericas(){
        return $this->hasMany(CompetenciaGenerica::class,'modelo_educativo_id','id');
    }
    public function competencias_genericas(){
        return $this->hasMany(CompetenciaGenerica::class,'modelo_educativo_id','id');
    }
}
