@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
  <div class="card-body">
    <h2 class="card-title">{{ $article->title }}</h2>
    <p class="text-muted small mb-3">
      Category: {{ $article->category->name }} | 
      Writer: {{ $article->writer->name }} | 
      Date: {{ $article->date }}
    </p>
    <hr>
    <p>{{ $article->content }}</p>
  </div>
</div>
@endsection
