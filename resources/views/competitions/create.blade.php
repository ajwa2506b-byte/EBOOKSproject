@extends('layout')

@section('content')

    <h2>Create Competition</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('competitions.store') }}" class="card p-4" style="max-width:600px;">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
                <option value="essay">Essay</option>
                <option value="story">Story</option>
                <option value="quiz">Quiz</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Rules</label>
            <textarea name="rules" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Topic (shown to participants)</label>
            <textarea name="topic" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Prize</label>
            <input type="text" name="prize" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Start Date & Time</label>
            <input type="datetime-local" name="start_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Duration (minutes) — e.g. 180 for 3 hours</label>
            <input type="number" name="duration_minutes" class="form-control" placeholder="180">
        </div>

        <button type="submit" class="btn btn-success">Create Competition</button>
    </form>

@endsection