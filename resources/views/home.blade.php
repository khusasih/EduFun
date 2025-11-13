@extends('layouts.app')

@section('content')
<div class="container mt-5 text-center">
    <h1>HOME PAGE TEST ✅</h1>
    <p>If you see this, your HomeController and route are working perfectly!</p>

    <h3>Categories:</h3>
    <ul>
        @foreach ($categories as $category)
            <li>{{ $category->name }}</li>
        @endforeach
    </ul>

    <h3>Writers:</h3>
    <ul>
        @foreach ($writers as $writer)
            <li>{{ $writer->name }}</li>
        @endforeach
    </ul>

    <h3>Latest Articles:</h3>
    <ul>
        @foreach ($latestArticles as $article)
            <li>{{ $article->title }} ({{ $article->category->name }})</li>
        @endforeach
    </ul>
</div>
@endsection
