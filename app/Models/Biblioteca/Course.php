<?php

namespace App\Models\Biblioteca;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'course_books';
    protected $connection = 'api_biblioteca';

    public $timestamps = false;

    protected $fillable = [
        'school_id',
        'school_name',
        'course_id',
        'course_name',
        'course_code',
        'semester',
        'biblionumber',
        'title',
        'author',
        'is_suggested',
        'isbn',
        'editorial',
        'ciudad',
        'año',
    ];
}
