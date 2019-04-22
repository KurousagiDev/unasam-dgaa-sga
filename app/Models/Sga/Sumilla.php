<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Sumilla extends Model
{
    protected $table = 'sga.sumillas';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'resumen', 'tipoCompetencia_id', 'competencia', 'unidadCompetencia'
    ];

    protected $hidden=[
        'created_at','updated_at'
    ];

    public function tipoCompetencia(){
        return $this->belongsTo(TipoCompetencia::class);
    }

    public function sumilla_capacidades(){
        return $this->hasMany(SumillaCapacidad::class);
    }

    public function sumilla_problemas(){
        return $this->hasMany(SumillaProblema::class);
    }
}
