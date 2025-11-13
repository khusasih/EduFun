@extends('layouts.app')

@section('content')
<div class="container mt-5">
  <h2 class="mb-4 text-center">Writer Details</h2>

  <div class="card mb-4 shadow-sm">
    <div class="card-body text-center">
      <h4 class="card-title">{{ $writer->name }}</h4>
      <p class="card-text text-muted">{{ $writer->email }}</p>
    </div>
  </div>

  <h3 class="mb-3 text-center">Articles by {{ $writer->name }}</h3>

  <div class="row justify-content-center">
    @forelse ($writer->articles as $article)
      <div class="col-md-5 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">{{ $article->title }}</h5>
            <p class="text-muted mb-1"><strong>Category:</strong> {{ $article->category->name }}</p>
            <p><strong>Date:</strong> {{ $article->date }}</p>
            <p class="card-text">{{ Str::limit($article->content, 100) }}</p>
          </div>
        </div>
      </div>
    @empty
      <p class="text-center text-muted">No articles found for this writer.</p>
    @endforelse
  </div>
</div>
@endsection
