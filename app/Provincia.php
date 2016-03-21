<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    public function distritos()
    {
        return $this->hasMany(\App\Distrito::class);
    }
}
