<?php

namespace App\Models\Sga;

use App\Ciclo;
use App\Escuela;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CicloElectivo extends Model
{
    use SoftDeletes;
    protected $table = 'sga.ciclo_electivos';
    protected $connection = 'sqlsrv';

    protected $casts = [
        'numerar' => 'boolean',
        'especialidad' => 'boolean'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];
    protected $fillable = [
        'escuela_id', 'plan_estudios_id', 'ciclo_id', 'numero', 'denominacion'
    ];
    protected $appends = [
        'total_creditos'
    ];

    public function getTotalCreditosAttribute()
    {
        return $this->cantidad * $this->numero_creditos;
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class);
    }

    public function plan_estudios()
    {
        return $this->belongsTo(PlanEstudio::class, 'plan_estudio_id');
    }

    public function ciclo()
    {
        return $this->belongsTo(Ciclo::class, 'ciclo_id', 'id');
    }
}
