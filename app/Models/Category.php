<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // У одной категории может быть много новостей
    public function news()
    {
        return $this->hasMany(News::class);
    }
}