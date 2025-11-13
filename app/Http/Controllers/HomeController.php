<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Writer;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $writers = Writer::all();

        $latestArticles = Article::with(['category', 'writer'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();


        return view('home', compact('categories', 'writers', 'latestArticles'));
    }
}
