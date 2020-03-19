<?php

namespace App\Models\Sva;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'mdl_user';
    protected $connection = 'pgsql';

    public $timestamps = false;
}
