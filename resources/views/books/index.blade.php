@extends('layout')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">All Books</h2>

    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="/books/create" class="btn btn-success mb-3">+ Add Book</a>
    @endif

    <!-- Category Filter Buttons -->
    <div class="mb-4">
        <a href="{{ route('books.index') }}" 
           class="btn btn-sm {{ !request('category') ? 'btn-dark' : 'btn-outline-dark' }} me-2 mb-2">
            All
        </a>
        @foreach($categories as $category)
        <a href="{{ route('books.index', ['category' => $category->slug]) }}" 
           class="btn btn-sm {{ request('category') == $category->slug ? 'btn-dark' : 'btn-outline-dark' }} me-2 mb-2">
            {{ $category->name }}
        </a>
        @endforeach
    </div>

    <!-- Books Grid -->
    <div class="row">
        @forelse($books as $book)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top" style="height:220px; object-fit:cover;" alt="{{ $book->title }}">
                    @else
                        <div style="height:220px; background:#e9ecef; display:flex; align-items:center; justify-content:center;">
                            <span class="text-muted">No Cover</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text text-muted mb-1">{{ $book->author }}</p>
                        <p class="card-text fw-bold">
                            {{ $book->is_free ? 'Free' : '$' . number_format($book->price, 2) }}
                        </p>
                        <a class="btn btn-primary btn-sm mt-auto" href="/books/{{ $book->id }}">View</a>
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <a class="btn btn-warning btn-sm mt-1" href="{{ route('books.edit', $book) }}">Edit</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p>No books found in this category.</p>
        @endforelse
    </div>
</div>
@endsection