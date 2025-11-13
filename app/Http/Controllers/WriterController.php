<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Writer;

class WriterController extends Controller
{
    public function index()
    {
        // Get all writers
        $writers = Writer::all();

        return view('writers', compact('writers'));
    }

    public function show($id)
    {
        // Show one writer and their articles
        $writer = Writer::with('articles.category')->findOrFail($id);

        return view('writer-details', compact('writer'));
    }
}
