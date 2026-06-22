@extends('layout')

@section('content')

    <h2>Competitions</h2>

    @auth
        @if(auth()->user()->isAdmin())
            <a href="{{ route('competitions.create') }}" class="btn btn-success mb-3">+ New Competition</a>
        @endif
    @endauth

    <div class="row">
        @forelse ($competitions as $comp)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $comp->title }}</h5>
                        <p class="card-text text-muted">{{ ucfirst($comp->type) }} competition</p>
                        <p class="card-text">Starts: {{ $comp->start_date->format('d M Y, h:i A') }}</p>
                        @if($comp->winner)
                            <p class="card-text"><strong>Winner:</strong> {{ $comp->winner->name }}</p>
                        @endif
                        <a href="{{ route('competitions.show', $comp) }}" class="btn btn-primary btn-sm">View</a>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('competitions.submissions', $comp) }}" class="btn btn-secondary btn-sm">Submissions</a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <p>No competitions yet.</p>
        @endforelse
    </div>

@endsection