<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Competition;

class HomeController extends Controller
{
    public function index()
    {
        $newReleases = Book::orderBy('created_at', 'desc')->take(3)->get();
        $topSellers  = Book::orderBy('sales_count', 'desc')->take(2)->get();

        $upcomingCompetitions = Competition::where('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(3)
            ->get();

        $pastWinners = Competition::where('end_date', '<', now())
            ->whereNotNull('winner_id')
            ->with('winner')
            ->orderBy('end_date', 'desc')
            ->take(5)
            ->get();

        return view('home', compact('newReleases', 'topSellers', 'upcomingCompetitions', 'pastWinners'));
    }
}