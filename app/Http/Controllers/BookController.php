<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $categories = DB::table('categories')->get();

        $books = Book::when($request->category, function($query) use ($request) {
            $category = DB::table('categories')->where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        })->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = DB::table('categories')->get();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        $pdfPath = null;
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $originalExtension = strtolower($file->getClientOriginalExtension());

            if ($originalExtension !== 'pdf') {
                return back()->withErrors(['pdf_file' => 'Only PDF files are allowed.'])->withInput();
            }

            $filename = uniqid('book_') . '.pdf';
            $destinationDir = storage_path('app/public/books_pdf');

            if (! file_exists($destinationDir)) {
                mkdir($destinationDir, 0777, true);
            }

            $file->move($destinationDir, $filename);
            $pdfPath = 'books_pdf/' . $filename;
        }

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $imgExtension = strtolower($image->getClientOriginalExtension());

            if (! in_array($imgExtension, ['jpg', 'jpeg', 'png'])) {
                return back()->withErrors(['cover_image' => 'Only JPG or PNG images are allowed.'])->withInput();
            }

            $imgFilename = uniqid('cover_') . '.' . $imgExtension;
            $coverDir = storage_path('app/public/book_covers');

            if (! file_exists($coverDir)) {
                mkdir($coverDir, 0777, true);
            }

            $image->move($coverDir, $imgFilename);
            $coverPath = 'book_covers/' . $imgFilename;
        }

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price' => $request->price ?? 0,
            'shipping_charge' => $request->shipping_charge ?? 0,
            'is_free' => $request->has('is_free'),
            'pdf_path' => $pdfPath,
            'cover_image' => $coverPath,
        ]);

        return redirect('/books');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function downloadPdf(Book $book)
    {
        if (! $book->is_free) {
            $hasPaidOrder = Order::where('user_id', auth()->id())
                ->where('book_id', $book->id)
                ->where('format', 'pdf')
                ->where('status', 'paid')
                ->exists();

            if (! $hasPaidOrder) {
                abort(403, 'You must purchase and pay for this book before downloading the PDF.');
            }
        }

        if (! $book->pdf_path) {
            abort(404, 'No PDF available for this book.');
        }

        return response()->download(
            storage_path('app/public/' . $book->pdf_path),
            basename($book->pdf_path),
            ['Content-Type' => 'application/pdf']
        );
    }

    public function edit(Book $book)
    {
        $categories = DB::table('categories')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        $pdfPath = $book->pdf_path;
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $originalExtension = strtolower($file->getClientOriginalExtension());

            if ($originalExtension !== 'pdf') {
                return back()->withErrors(['pdf_file' => 'Only PDF files are allowed.'])->withInput();
            }

            $filename = uniqid('book_') . '.pdf';
            $destinationDir = storage_path('app/public/books_pdf');

            if (! file_exists($destinationDir)) {
                mkdir($destinationDir, 0777, true);
            }

            $file->move($destinationDir, $filename);
            $pdfPath = 'books_pdf/' . $filename;
        }

        $coverPath = $book->cover_image;
        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $imgExtension = strtolower($image->getClientOriginalExtension());

            if (! in_array($imgExtension, ['jpg', 'jpeg', 'png'])) {
                return back()->withErrors(['cover_image' => 'Only JPG or PNG images are allowed.'])->withInput();
            }

            $imgFilename = uniqid('cover_') . '.' . $imgExtension;
            $coverDir = storage_path('app/public/book_covers');

            if (! file_exists($coverDir)) {
                mkdir($coverDir, 0777, true);
            }

            $image->move($coverDir, $imgFilename);
            $coverPath = 'book_covers/' . $imgFilename;
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price' => $request->price ?? 0,
            'shipping_charge' => $request->shipping_charge ?? 0,
            'is_free' => $request->has('is_free'),
            'pdf_path' => $pdfPath,
            'cover_image' => $coverPath,
        ]);

        return redirect('/books');
    }
}