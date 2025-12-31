<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsItem extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'image', 'content', 'published_at'];


    // anders Call to a member function format() on string  error
    protected $casts = [
        'published_at' => 'date',
    ];
}
