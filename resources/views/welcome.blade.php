<!--
Author: Leon Wasiliew
Date: 2025-12-13
INET2005
-->

<!-- Resource: https://laravel.com/docs/12.x/blade -->

@extends('layouts.app')

@section('content')
<div class="container my-4 text-center">

    <!-- Displays page title -->
    <h1 class=mb-4>IMS</h1>

    <!-- Displays action buttons -->
    <div>
        <a href="{{ url('/categories') }}" class="btn btn-outline-primary me-2">
            Categories Section
        </a>

        <a href="{{ url('/items') }}" class="btn btn-outline-primary">
            Products Section
        </a>
    </div>

</div>
@endsection