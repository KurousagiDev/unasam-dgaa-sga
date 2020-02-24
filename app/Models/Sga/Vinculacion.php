<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Vinculacion extends Model
{
    protected $table = 'plan_curricular.vinculaciones';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'programa'
    ];

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class);
    }
}
