<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Facultad extends Model
{
    protected $table = 'facultades';
    protected $casts = [
        'id' => 'string'
    ];

    public function escuelas()
    {
        return $this->hasMany(Escuela::class);
    }
}
