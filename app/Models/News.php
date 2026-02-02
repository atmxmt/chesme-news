<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    // Новость принадлежит автору
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // Новость принадлежит категории
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}


