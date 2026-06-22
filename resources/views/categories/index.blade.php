@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">📚 Book Categories</h2>

    <div class="row">
        @foreach($categories as $category)
        <div class="col-md-3 mb-4">
            <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                <div class="card text-center shadow h-100">
                    <div class="card-body">
                        <div style="font-size: 50px;">{{ $category->icon }}</div>
                        <h5 class="card-title mt-2">{{ $category->name }}</h5>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection