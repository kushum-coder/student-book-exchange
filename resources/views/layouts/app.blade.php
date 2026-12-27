<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Book Exchange')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav">
            <a href="{{ route('home') }}" class="logo">📚 BookExchange</a>
            <nav class="nav-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="#">Browse</a>
                <a href="#">Sell a Book</a>
                <a href="#" class="btn btn-small">Login</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            &copy; {{ date('Y') }} Student Book Exchange · Herald College Kathmandu
        </div>
    </footer>
</body>
</html>