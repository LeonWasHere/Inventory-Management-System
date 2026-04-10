<!--
Author: Leon Wasiliew
Date: 2025-12-13
INET2005
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Names Web App -->
    <title>Inventory Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Bootstrap Navigation Bar (NavBar) -->
    <nav class="navbar">
        <div class="constainer">
            <a class="navbar-brand" href="{{ url('/categories') }}">Inventory Management System</a>
        </div>
    </nav>

    <!-- Blade PHP Main Content -->
    <main class="container my-4">
        @yield('content')
    </main>

    <!-- Displays Common Footer -->
    <footer class="text-center">
        &copy; Leon Wasiliew ({{ date('Y') }}) IMS
    </footer>

    <!-- Includes Page Specific Scripts (products/index.blade.php) -->
    @yield('scripts')
</body>
</html>