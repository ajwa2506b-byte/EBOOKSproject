@extends('layout')

@section('content')

    <h2>Submissions: {{ $competition->title }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Participant</th>
            <th>File</th>
            <th>Submitted At</th>
            <th>Action</th>
        </tr>
        @forelse ($submissions as $submission)
            <tr>
                <td>{{ $submission->user->name }}</td>
                <td><a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank">View File</a></td>
                <td>{{ $submission->submitted_at->format('d M Y, h:i A') }}</td>
                <td>
                    @if($competition->winner_id == $submission->user_id)
                        <span class="badge bg-success">Winner</span>
                    @else
                        <form method="POST" action="{{ route('competitions.set-winner', $competition) }}">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $submission->user_id }}">
                            <button class="btn btn-sm btn-primary">Set as Winner</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No submissions yet.</td></tr>
        @endforelse
    </table>

@endsection