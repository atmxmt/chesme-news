<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
public function index()
{
    $categories = Category::all(); 
    $news = News::with('category')->latest()->paginate(9);
    
    return view('news.index', compact('news', 'categories'));
}

public function category($slug)
{
    
    $categories = Category::all(); 

    $category = Category::where('slug', $slug)->firstOrFail();

    $news = News::where('category_id', $category->id)
                ->latest()
                ->paginate(9);

    return view('category.show', compact('news', 'categories', 'category'));
}
}

