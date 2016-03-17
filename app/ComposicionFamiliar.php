<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ComposicionFamiliar extends Model
{
    protected $table = 'composicion_familiar';

    protected $guarded = [
        'id', 'ficha_id', 'created_at', 'updated_at'
    ];
}
