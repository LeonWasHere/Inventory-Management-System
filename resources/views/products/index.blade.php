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
    <h1>Product List</h1>

    <!-- Displays success message if a product operation was successful -->
    @if(session('success'))
        <div class="alert alert-success">{{session ('success') }}</div>
    @endif

    <!-- Link to create a new product -->
    <div>
        <a href="{{ url('/items/create') }}" class="btn btn-outline-primary">Add Product</a>
    </div>

    <!-- Displays products as table rows -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Title</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>SKU</th>
                <th>Image</th>
                <th>Operations</th>
            </tr>
        </thead>
        <tbody>
            <!-- Loops through products -->
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->category->name }}</td>
                <td>{{ $product->title }}</td>
                <td>{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->quantity }}</td>
                <td>{{ $product->sku }}</td>
                <td>
                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->title }}" width="75">
                </td>
                <td>
                    <!-- Displays edit button -->
                    <a href="{{ url('/items/' . $product->id . '/edit') }}" class="btn btn-warning btn-sm" >Edit</a>

                    <!-- Delete button -->
                    <form action="{{ url('/items/' . $product->id) }}" method="POST" class="delete-operation">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach

        <!-- Displays message if no products exist -->
        @if($products->isEmpty())
        <tr>
            <td colspan="8" class="text-center">No products found. To view a product you must add one first.</td>
        </tr>
        @endif   
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
    // Pauses until the page is loaded
    document.addEventListener('DOMContentLoaded', function() {

        // Retrieves all delete forms
        const deleteForms = document.querySelectorAll('.delete-operation');

        // Loops through each of them
        deleteForms.forEach(form => {
            
            // Applies event listener when the user attempts to delete it
            form.addEventListener('submit', function(event) {

                // Confirms if the user wants to delete the product
                const confirmed = confirm('Are you sure you want to delete this product?');

                // Stops the event from going through
                if (!confirmed) {
                    event.preventDefault();
                }
            });
        });
    });
</script>
@endsection