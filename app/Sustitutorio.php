<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Sustitutorio extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'sustitutorio', 'aplazado',' alumno', 'curso','nota_id'
    ];

    public function nota ()
    {
        return $this->belongsTo(Nota::class);
    }
}
