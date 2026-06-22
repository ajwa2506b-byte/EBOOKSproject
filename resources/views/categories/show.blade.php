@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">{{ $category->icon }} {{ $category->name }}</h2>

    <div class="row">
        @forelse($books as $book)
        <div class="col-md-3 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $book->title }}</h5>
                    <p class="card-text">{{ $book->description }}</p>
                    <p class="text-success fw-bold">Rs. {{ $book->price }}</p>
                    <a href="#" class="btn btn-primary btn-sm">View Book</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <h5 class="text-muted">No books found in this category yet!</h5>
        </div>
        @endforelse
    </div>

    <div class="mt-3">
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Back to Categories</a>
    </div>
</div>
@endsection