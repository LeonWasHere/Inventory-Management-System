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
    <h1>Edit Category</h1>

    <!-- Displays validation errors -->
    @if ($errors->any()) 
        <div class="alert alert-danger">
            <ul>
                <!-- Loops through each error -->
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Displays form to update category -->
    <form action="{{ url('/categories/' . $category->id) }}" method="POST">
        <!-- https://www.laravel.wiki/en/blade#csrf-field -->
        @csrf
        @method('PUT')


        <!-- Displays category name input -->
        <div class="mb-2">
            <label for="name" class="form-label">Category Name</label>
            <input type="text" name="name" id="name" class="form-control" 
                value="{{ old('name', $category->name) }}" required>
            <p>The name must be unique</p>
        </div>

        <!-- Displays form buttons -->
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ url('/categories') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection