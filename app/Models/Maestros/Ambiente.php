<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class Ambiente extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Ambiente';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'Sede',
        'Ambiente',
        'Capacidad',
        'Descripcion',
        'TipoAmbiente',
        'Lugar',
        'Activo',
        'Pabellon',
    ];

    protected $primaryKey = 'Ambiente';

    protected $casts = [
        'Ambiente' => 'string',
        'Activo' => 'boolean',
    ];

    public function scopePorClave($query, $sede, $ambiente)
    {
        return $query->where('Sede', $sede)->where('Ambiente', $ambiente);
    }

    public static function findPorClave($sede, $ambiente)
    {
        return static::porClave($sede, $ambiente)->first();
    }

    public function lugar()
    {
        return $this->belongsTo(Lugar::class, 'Lugar', 'Lugar');
    }

    public function tipoAmbiente()
    {
        return $this->belongsTo(TipoAmbiente::class, 'TipoAmbiente', 'Tipoambiente');
    }
}
