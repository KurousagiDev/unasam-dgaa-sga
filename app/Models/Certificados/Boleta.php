<?php

namespace App\Models\Certificados;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Boleta extends Model
{
    use SoftDeletes;

    protected $table = 'certificados.boletas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'numero', 'monto', 'fecha', 'anulado'
    ];

    protected $dates = [
        'fecha'
    ];

    protected $casts = [
        'monto' => 'float'
    ];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function getFechaAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

}
