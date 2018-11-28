<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Lectura extends Model
{
    protected $fillable = ['anuncio_id', 'usuario_id', 'usuario_type'];
}
