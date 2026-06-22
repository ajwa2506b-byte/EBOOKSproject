@extends('layout')
@section('content')
<div class="container mt-4">
<h2>Add Book</h2>
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="/books" enctype="multipart/form-data">
    @csrf
    <div class="mb-2">
        <input class="form-control" name="title" placeholder="Book Title" required>
    </div>
    <div class="mb-2">
        <input class="form-control" name="author" placeholder="Author" required>
    </div>
    <div class="mb-2">
        <textarea class="form-control" name="description" placeholder="Description"></textarea>
    </div>

    <!-- Category Dropdown -->
    <div class="mb-2">
        <select class="form-control" name="category_id">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-2">
        <input class="form-control" name="price" type="number" step="0.01" placeholder="Price">
    </div>
    <div class="mb-2">
        <input class="form-control" name="shipping_charge" type="number" step="0.01" placeholder="Shipping Charge (for Hard Copy / CD)">
    </div>
    <div class="mb-2 form-check">
        <input class="form-check-input" type="checkbox" name="is_free" value="1" id="isFree">
        <label class="form-check-label" for="isFree">This book is free</label>
    </div>
    <div class="mb-2">
        <label class="form-label">Upload PDF (optional)</label>
        <input class="form-control" type="file" name="pdf_file" accept="application/pdf">
    </div>
    <div class="mb-2">
        <label class="form-label">Cover Image (JPG/PNG)</label>
        <input class="form-control" type="file" name="cover_image" accept="image/jpeg,image/png">
    </div>
    <button class="btn btn-success">Save Book</button>
</form>
</div>
@endsection