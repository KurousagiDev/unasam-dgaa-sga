<?php

namespace App\Models\Calidad;

use Illuminate\Database\Eloquent\Model;

class Indicador extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'calidad.indicadores';

    protected $fillable = [
        'minimo', 'satisfactorio', 'sobresaliente', 'objetivo'
    ];
    protected $casts = [
        'calculable' => 'boolean'
    ];
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function variables ()
    {
        return $this->hasMany(Variable::class);
    }
    public function periodos ()
    {
        return $this->hasMany(Periodo::class);
    }
}
