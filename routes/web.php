<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    CategoryController,
    ArticleController,
    WriterController,
    AboutUsController,
    HomeController
};

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
Route::get('/writers', [WriterController::class, 'index'])->name('writers');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.show');
Route::get('/writers/{id}', [WriterController::class, 'show'])->name('writers.show');
Route::get('/about', [AboutUsController::class, 'index'])->name('about');