<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CompetitionController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public: anyone can browse books list
Route::get('/books', [BookController::class, 'index'])->name('books.index');

// Admin only: manage books (must come BEFORE the {book} wildcard route below)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});

// Public: view a single book (wildcard — must come AFTER /books/create)
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

// Customer order + download routes
Route::middleware('auth')->group(function () {
    Route::get('/books/{book}/order', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/books/{book}/order', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/books/{book}/download', [BookController::class, 'downloadPdf'])->name('books.download');
});

// Admin order management
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/orders', [OrderController::class, 'adminIndex'])->name('orders.admin-index');
    Route::patch('/admin/orders/{order}/paid', [OrderController::class, 'markPaid'])->name('orders.mark-paid');
});

// Public: browse competitions list
Route::get('/competitions', [CompetitionController::class, 'index'])->name('competitions.index');

// Admin: manage competitions (must come BEFORE the {competition} wildcard route below)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/competitions/create', [CompetitionController::class, 'create'])->name('competitions.create');
    Route::post('/competitions', [CompetitionController::class, 'store'])->name('competitions.store');
    Route::get('/competitions/{competition}/submissions', [CompetitionController::class, 'submissions'])->name('competitions.submissions');
    Route::post('/competitions/{competition}/winner', [CompetitionController::class, 'setWinner'])->name('competitions.set-winner');
});

// Public: view a single competition (wildcard — must come AFTER /competitions/create)
Route::get('/competitions/{competition}', [CompetitionController::class, 'show'])->name('competitions.show');

// Customer: submit competition entry
Route::middleware('auth')->group(function () {
    Route::post('/competitions/{competition}/submit', [CompetitionController::class, 'submit'])->name('competitions.submit');
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');
});

require __DIR__.'/auth.php';