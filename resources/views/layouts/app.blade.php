<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand navbar-dark bg-dark px-3">
        <span class="navbar-brand">📚 Library Log</span>
        <div class="navbar-nav">
            <a class="nav-link {{ request()->routeIs('books.*') ? 'active fw-bold' : '' }}"
               href="{{ route('books.index') }}">Books</a>
            <a class="nav-link {{ request()->routeIs('borrowings.create') ? 'active fw-bold' : '' }}"
               href="{{ route('borrowings.create') }}">Borrow a Book</a>
            <a class="nav-link {{ request()->routeIs('borrowings.index') ? 'active fw-bold' : '' }}"
               href="{{ route('borrowings.index') }}">Borrowing Log</a>
        </div>
    </nav>

    <div class="container my-4">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>