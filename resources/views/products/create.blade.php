<!--
Author: Leon Wasiliew
Date: 2025-12-13
INET2005
-->

<!-- Resource: https://laravel.com/docs/12.x/blade -->

@extends('layouts.app')

@section('content')
<div class="container my-4">

    <!-- Displays page title -->
    <h1>Add Product</h1>

    <!-- Displays validation errors -->
    @if ($errors->any()) 
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Displays form to create product -->
    <form action="{{ url('/items') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Displays category dropdown menu -->
        <div class="mb-2">
            <label for="category_id" class="form-label">Choose Category</label>
            <select name="category_id" id="category_id" class="form-control" required>
                <option value="">Select</option>

                <!-- Loops through each category and displays them in the dropdown -->
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Displays product title input -->
        <div class="mb-2">
            <label for="title" class="form-label">Product Title</label>
            <input type="text" name="title" id="title" class="form-control" 
                value="{{ old('title') }}" placeholder="Enter product title" required>
        </div>

        <!-- Displays product description input -->
        <div class="mb-2">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="3" class="form-control" required>{{ old('description') }}</textarea>
        </div>

        <!-- Displays product price input -->
        <div class="mb-2">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" name="price" id="price" class="form-control" 
                value="{{ old('price') }}" required>
        </div>

        <!-- Displays product quantity input -->
        <div class="mb-2">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" id="quantity" class="form-control" 
                value="{{ old('quantity') }}" required>
        </div>

        <!-- Displays product sku input -->
        <div class="mb-2">
            <label for="sku" class="form-label">SKU</label>
            <input type="text" name="sku" id="sku" class="form-control" 
                value="{{ old('sku') }}" placeholder="Enter SKU" required>
        </div>

        <!-- Displays product image input -->
        <div class="mb-2">
            <label for="image" class="form-label">Upload Image</label>
            <input type="file" name="image" id="image" class="form-control" required>
        </div>

        <!-- Displays form buttons -->
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ url('/items') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection