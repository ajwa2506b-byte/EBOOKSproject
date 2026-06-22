@extends('layout')

@section('content')

   <div class="hero">
        <h1>Welcome to Our Online Publication</h1>
        <p>Browse books, subscribe for updates, and join our writing competitions.</p>
    </div>

    <h2>New Releases</h2>
    <div class="row mb-4">
        @forelse ($newReleases as $book)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text text-muted">{{ $book->author }}</p>
                        <p class="card-text">{{ Str::limit($book->description, 80) }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>No books added yet.</p>
        @endforelse
    </div>

    <h2>Top Selling Books</h2>
    <div class="row mb-4">
        @forelse ($topSellers as $book)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text text-muted">{{ $book->author }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>No data yet.</p>
        @endforelse
    </div>

    <h2>Upcoming Competitions</h2>
    <div class="mb-4">
        @forelse ($upcomingCompetitions as $comp)
            <div class="alert alert-info">
                <strong>{{ $comp->title }}</strong> — Starts: {{ $comp->start_date->format('d M Y') }}
            </div>
        @empty
            <p>No competitions scheduled.</p>
        @endforelse
    </div>

    <h2>Recent Winners</h2>
    <div class="mb-4">
        @forelse ($pastWinners as $comp)
            <div class="alert alert-secondary">
                <strong>{{ $comp->title }}</strong> — Winner: {{ $comp->winner->name ?? 'N/A' }}
            </div>
        @empty
            <p>No winners announced yet.</p>
        @endforelse
    </div>

@endsection