@extends('layout')
@section('content')
<div class="container mt-4">
<h2>Edit Book</h2>
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <input class="form-control" name="title" value="{{ old('title', $book->title) }}" placeholder="Book Title" required>
    </div>
    <div class="mb-2">
        <input class="form-control" name="author" value="{{ old('author', $book->author) }}" placeholder="Author" required>
    </div>
    <div class="mb-2">
        <textarea class="form-control" name="description" placeholder="Description">{{ old('description', $book->description) }}</textarea>
    </div>

    <!-- Category Dropdown -->
    <div class="mb-2">
        <select class="form-control" name="category_id">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-2">
        <input class="form-control" name="price" type="number" step="0.01" value="{{ old('price', $book->price) }}" placeholder="Price">
    </div>
    <div class="mb-2">
        <input class="form-control" name="shipping_charge" type="number" step="0.01" value="{{ old('shipping_charge', $book->shipping_charge) }}" placeholder="Shipping Charge">
    </div>
    <div class="mb-2 form-check">
        <input class="form-check-input" type="checkbox" name="is_free" value="1" id="isFree" {{ $book->is_free ? 'checked' : '' }}>
        <label class="form-check-label" for="isFree">This book is free</label>
    </div>
    <div class="mb-2">
        <label class="form-label">Current PDF:</label>
        <p>{{ $book->pdf_path ? basename($book->pdf_path) : 'None uploaded' }}</p>
        <label class="form-label">Replace PDF (optional)</label>
        <input class="form-control" type="file" name="pdf_file" accept="application/pdf">
    </div>
    <div class="mb-2">
        <label class="form-label">Current Cover:</label><br>
        @if($book->cover_image)
            <img src="{{ asset('storage/' . $book->cover_image) }}" style="height:150px;" class="mb-2 rounded"><br>
        @else
            <p>None uploaded</p>
        @endif
        <label class="form-label">Replace Cover Image (optional)</label>
        <input class="form-control" type="file" name="cover_image" accept="image/jpeg,image/png">
    </div>
    <button class="btn btn-success">Update Book</button>
</form>
</div>
@endsection