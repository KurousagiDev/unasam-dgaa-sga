<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class ValoracionGrupo extends Model
{
    protected $table = 'plan_curricular.valoracion_grupos';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'nombre'
    ];

    public function variables()
    {
        return $this->hasMany(ValoracionVariable::class, 'grupo_id', 'id');
    }
}
