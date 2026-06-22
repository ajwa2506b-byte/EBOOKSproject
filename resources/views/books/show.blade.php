@extends('layout')

@section('content')

<div class="row">
    <div class="col-md-4">
        @if($book->cover_image)
            <img src="{{ asset('storage/' . $book->cover_image) }}" class="img-fluid rounded shadow-sm" alt="{{ $book->title }}">
        @else
            <div style="height:320px; background:#e9ecef; display:flex; align-items:center; justify-content:center;" class="rounded">
                <span class="text-muted">No Cover</span>
            </div>
        @endif
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3>{{ $book->title }}</h3>
                <p><b>Author:</b> {{ $book->author }}</p>
                <p><b>Description:</b> {{ $book->description }}</p>
                <p><b>Price:</b> {{ $book->is_free ? 'Free' : '$' . number_format($book->price, 2) }}</p>

                @auth
                    <a class="btn btn-success" href="{{ route('orders.create', $book) }}">Order This Book</a>
                    @if($book->pdf_path)
                        <a class="btn btn-outline-primary" href="{{ route('books.download', $book) }}">Download PDF</a>
                    @endif
                @else
                    <a class="btn btn-success" href="{{ route('login') }}">Login to Order</a>
                @endauth

                <a class="btn btn-secondary" href="/books">Back</a>
            </div>
        </div>
    </div>
</div>

@endsection