<?php

use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NewsController::class, 'index'])->name('news.index');

Route::get('/news', [NewsController::class, 'index']);

Route::get('/category/{slug}', [NewsController::class, 'category'])->name('category.show');

