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
    <h1>Category List</h1>

    <!-- Displays success message if a category operation was successful -->
    @if(session('success'))
        <div class="alert alert-success">{{session ('success') }}</div>
    @endif

    <!-- Link to create a new category -->
    <div>
        <a href="{{ url('/categories/create') }}" class="btn btn-outline-primary">Add Category</a>
    </div>

    <!-- Displays categories as table rows -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Operations</th>
            </tr>
        </thead>
        <tbody>
            <!-- Loops through categories -->
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <!-- Displays edit button -->
                    <a href="{{ url('/categories/' . $category->id . '/edit') }}" class="btn btn-warning btn-sm" >Edit</a>

                    <!-- TODO: Implement delete button -->
                </td>
            </tr>
            @endforeach

        <!-- Displays message if no categories exist -->
        @if($categories->isEmpty())
        <tr>
            <td colspan="3" class="text-center">No categories found. To view a category you must add one first.</td>
        </tr>
        @endif   
        </tbody>
    </table>
</div>
@endsection