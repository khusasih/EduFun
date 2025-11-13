<?php

namespace App\Http\Controllers;

//jangan lupa tambahin ini
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function index()
    {
        return view('about-us');
    }
}
