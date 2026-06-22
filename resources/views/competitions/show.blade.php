@extends('layout')

@section('content')

    <h2>{{ $competition->title }}</h2>
    <p class="text-muted">{{ ucfirst($competition->type) }} Competition</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card p-4 mb-4">
        <p><strong>Prize:</strong> {{ $competition->prize ?? 'N/A' }}</p>
        <p><strong>Rules:</strong> {{ $competition->rules ?? 'No specific rules listed.' }}</p>
        <p><strong>Topic:</strong> {{ $competition->topic ?? 'To be announced' }}</p>
        <p><strong>Starts:</strong> {{ $competition->start_date->format('d M Y, h:i A') }}</p>

        @if($deadline)
            <p><strong>Submission Deadline:</strong> {{ $deadline->format('d M Y, h:i A') }}</p>
            <p id="countdown" class="fw-bold text-danger"></p>
        @endif

        @if($competition->winner)
            <div class="alert alert-info">Winner: <strong>{{ $competition->winner->name }}</strong></div>
        @endif
    </div>

    @auth
        @if($alreadySubmitted)
            <div class="alert alert-secondary">You have already submitted your entry for this competition.</div>
        @else
            <div class="card p-4" style="max-width:500px;">
                <h5>Submit Your Entry</h5>
                <form method="POST" action="{{ route('competitions.submit', $competition) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Upload File (PDF, DOC, DOCX, TXT — max 5MB)</label>
                        <input type="file" name="submission_file" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success" id="submitBtn">Submit Entry</button>
                </form>
            </div>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-success">Login to Submit</a>
    @endauth

    @if($deadline)
    <script>
        const deadline = new Date("{{ $deadline->toIso8601String() }}").getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const diff = deadline - now;
            const countdownEl = document.getElementById('countdown');
            const submitBtn = document.getElementById('submitBtn');

            if (diff <= 0) {
                if (countdownEl) countdownEl.textContent = "Submission window closed.";
                if (submitBtn) submitBtn.disabled = true;
                return;
            }

            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            if (countdownEl) {
                countdownEl.textContent = `Time remaining: ${hours}h ${minutes}m ${seconds}s`;
            }

            setTimeout(updateCountdown, 1000);
        }

        updateCountdown();
    </script>
    @endif

@endsection