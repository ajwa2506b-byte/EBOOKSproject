<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompetitionController extends Controller
{
    // Public: list all competitions
    public function index()
    {
        $competitions = Competition::orderBy('start_date', 'desc')->get();
        return view('competitions.index', compact('competitions'));
    }

    // Public: view one competition + submission form if open
    public function show(Competition $competition)
    {
        $deadline = null;
        if ($competition->duration_minutes) {
            $deadline = $competition->start_date->copy()->addMinutes($competition->duration_minutes);
        }

        $alreadySubmitted = false;
        if (auth()->check()) {
            $alreadySubmitted = Submission::where('competition_id', $competition->id)
                ->where('user_id', auth()->id())
                ->exists();
        }

        return view('competitions.show', compact('competition', 'deadline', 'alreadySubmitted'));
    }

    // Customer submits essay/story file
    public function submit(Request $request, Competition $competition)
    {
        $request->validate([
            'submission_file' => 'required|file|mimes:pdf,doc,docx,txt|max:5120',
        ]);

        // Server-side time window check
        if ($competition->duration_minutes) {
            $deadline = $competition->start_date->copy()->addMinutes($competition->duration_minutes);
            if (now()->greaterThan($deadline)) {
                return back()->with('error', 'Submission window has closed.');
            }
        }

        $alreadySubmitted = Submission::where('competition_id', $competition->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadySubmitted) {
            return back()->with('error', 'You have already submitted for this competition.');
        }

        $path = $request->file('submission_file')->store('submissions', 'public');

        Submission::create([
            'competition_id' => $competition->id,
            'user_id' => auth()->id(),
            'file_path' => $path,
            'submitted_at' => now(),
        ]);

        return redirect()->route('competitions.show', $competition)->with('success', 'Submission received!');
    }

    // Admin: create competition form
    public function create()
    {
        return view('competitions.create');
    }

    // Admin: store new competition
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:essay,story,quiz',
            'rules' => 'nullable|string',
            'topic' => 'nullable|string',
            'prize' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        Competition::create($request->all());

        return redirect()->route('competitions.index')->with('success', 'Competition created.');
    }

    // Admin: view submissions for a competition + pick winner
    public function submissions(Competition $competition)
    {
        $submissions = $competition->submissions()->with('user')->get();
        return view('competitions.submissions', compact('competition', 'submissions'));
    }

    // Admin: set winner
    public function setWinner(Request $request, Competition $competition)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);

        $competition->winner_id = $request->user_id;
        $competition->save();

        return redirect()->route('competitions.submissions', $competition)->with('success', 'Winner selected.');
    }
}