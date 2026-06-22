@extends('layout')

@section('content')

    <h2>Dashboard</h2>

    <div class="card p-4">
        <p>You're logged in as <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }}).</p>

        @if(auth()->user()->isAdmin())
            <p>As an admin, you can manage books, competitions, and view all orders using the navbar links.</p>
        @else
            <p>Browse books, place orders, and join competitions using the navbar links above.</p>
        @endif
    </div>

@endsection