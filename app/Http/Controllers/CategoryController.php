<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')->get();
        return view('categories.index', compact('categories'));
    }

    public function show($slug)
    {
        $category = DB::table('categories')->where('slug', $slug)->first();
        $books = DB::table('books')->where('category_id', $category->id)->get();
        return view('categories.show', compact('category', 'books'));
    }
}