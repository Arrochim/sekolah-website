<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
    'type', 'title', 'slug', 'img', 'excerpt', 'content', 'date', 'is_published',
];

protected $casts = [
    'is_published' => 'boolean',
];

    //
}
