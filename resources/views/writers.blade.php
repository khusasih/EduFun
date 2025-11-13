@extends('layouts.app')

@section('content')
<h2 class="text-center mb-4">Writers</h2>

<div class="row justify-content-center">
  @foreach ($writers as $writer)
  <div class="col-md-3 mb-3">
    <div class="card shadow-sm text-center">
      <div class="card-body">
        <h5 class="card-title">{{ $writer->name }}</h5>
        <p class="text-muted small">{{ $writer->email }}</p>
        <a href="{{ route('writers.show', $writer->id) }}" class="btn btn-outline-primary btn-sm">View Articles</a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
