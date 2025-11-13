@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">Categories</h2>

<div class="row justify-content-center">
  @foreach ($categories as $category)
  <div class="col-md-4 mb-3">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5 class="card-title">{{ $category->name }}</h5>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
