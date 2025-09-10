<?php

namespace App\Models\Biblioteca;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $table = 'school_books';
    protected $connection = 'api_biblioteca';

    public $timestamps = false;

    protected $fillable = [
        'school_id',
        'school_name',
        'biblionumber',
        'title',
        'author',
    ];
}
