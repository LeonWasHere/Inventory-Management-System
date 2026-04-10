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
    <h1>Add Category</h1>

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

    <!-- Displays form to create category -->
    <form action="{{ url('/categories') }}" method="POST">
        <!-- https://www.laravel.wiki/en/blade#csrf-field -->
        @csrf

        <!-- Displays category name input -->
        <div class="mb-2">
            <label for="name" class="form-label">Category Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" 
                placeholder="Enter Category Name (e.g., Produce)" required>
        </div>

        <!-- Displays form buttons -->
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ url('/categories') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection