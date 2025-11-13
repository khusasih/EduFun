<?php

namespace App\Http\Controllers;

use App\Models\Article; //jangan lupa tambahin ini
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index() //ini juga
    {
        // Get a single article by ID with writer and category
        $article = Article::with(['writer', 'category'])->get();

        return view('articles', compact('article'));
    }
}
