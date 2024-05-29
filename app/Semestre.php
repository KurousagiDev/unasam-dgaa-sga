<?php

namespace App;

use App\Models\Semestre\Tipo;
use Illuminate\Database\Eloquent\Model;

class Semestre extends Model
{
    protected $connection = 'sqlsrv';
    protected $primaryKey = 'Semestre';
    protected $table = 'Semestre';
    public $timestamps = false;

    protected $casts = [
        'Semestre' => 'string',
        'tiene_ingresantes' => 'boolean',
        'conectado_tesoreria' => 'boolean'
    ];

    protected $visible = [
        'Semestre', 'nombre', 'id', 'nombre_completo'
    ];

    public function scopeOrdenado($query)
    {
        return $query->orderBy('Semestre', 'Desc');
    }

    public function getNombreCompletoAttribute()
    {
        return !$this->nombre?$this->Semestre:$this->nombre;
    }

    public function tipo(){
        return $this->belongsTo(Tipo::class);
    }
}
