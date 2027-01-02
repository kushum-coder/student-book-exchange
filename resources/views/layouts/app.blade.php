<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Book Exchange')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    {{-- Faint spider webs in the corners (decoration only) --}}
    <svg class="web web-top" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
        <path d="M0 0L200 0M0 0L191 59M0 0L141 141M0 0L59 191M0 0L0 200M40 0L38 12L28 28L12 38L0 40M80 0L76 24L57 57L24 76L0 80M125 0L119 38L88 88L38 119L0 125M175 0L167 52L124 124L52 167L0 175"/>
    </svg>
    <svg class="web web-bottom" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
        <path d="M0 0L200 0M0 0L191 59M0 0L141 141M0 0L59 191M0 0L0 200M40 0L38 12L28 28L12 38L0 40M80 0L76 24L57 57L24 76L0 80M125 0L119 38L88 88L38 119L0 125M175 0L167 52L124 124L52 167L0 175"/>
    </svg>

    <header class="site-header">
        <div class="container nav">
            <a href="{{ route('home') }}" class="logo">
                <svg class="logo-bat" viewBox="0 0 200 72" aria-hidden="true" focusable="false">
                    <path d="M100 34 L93 24 L91 37 C78 30 56 21 28 20 C16 20 6 25 0 33 C13 33 22 40 24 50 C32 42 43 44 48 55 C56 47 67 49 72 60 C80 53 89 55 95 63 L100 70 L105 63 C111 55 120 53 128 60 C133 49 144 47 152 55 C157 44 168 42 176 50 C178 40 187 33 200 33 C194 25 184 20 172 20 C144 21 122 30 109 37 L107 24 Z"/>
                </svg>
                BookExchange
            </a>

            <button class="nav-toggle" aria-label="Open menu" aria-expanded="false">☰</button>

            <nav class="nav-links" id="nav-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('books.index') }}">Browse</a>

                @auth
                    <a href="{{ route('books.create') }}">Sell a Book</a>
                    <a href="{{ route('books.mine') }}">My Books</a>

                    @can('admin')
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endcan

                    <span class="nav-user">Hi, {{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="link-button">Logout</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-small">Register</a>
                @endguest
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert-success" role="status">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <svg class="footer-bat" viewBox="0 0 200 72" aria-hidden="true" focusable="false">
                <path d="M100 34 L93 24 L91 37 C78 30 56 21 28 20 C16 20 6 25 0 33 C13 33 22 40 24 50 C32 42 43 44 48 55 C56 47 67 49 72 60 C80 53 89 55 95 63 L100 70 L105 63 C111 55 120 53 128 60 C133 49 144 47 152 55 C157 44 168 42 176 50 C178 40 187 33 200 33 C194 25 184 20 172 20 C144 21 122 30 109 37 L107 24 Z"/>
            </svg>
            &copy; {{ date('Y') }} Student Book Exchange · Herald College Kathmandu
        </div>
    </footer>

    <script>
        // Open and close the menu on small screens
        const toggle = document.querySelector('.nav-toggle');
        const links = document.getElementById('nav-links');

        toggle.addEventListener('click', () => {
            const isOpen = links.classList.toggle('open');
            toggle.setAttribute('aria-expanded', isOpen);
            toggle.textContent = isOpen ? '✕' : '☰';
        });

        // Show / hide password
        document.querySelectorAll('.toggle-password').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.target);
                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';
                button.classList.toggle('is-visible', isHidden);
                button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            });
        });

        // Hide the price field for exchange books
        const priceField = document.getElementById('price-field');

        if (priceField) {
            const updatePriceField = () => {
                const selected = document.querySelector('input[name="listing_type"]:checked');
                priceField.hidden = selected && selected.value === 'exchange';
            };

            document.querySelectorAll('input[name="listing_type"]').forEach((radio) => {
                radio.addEventListener('change', updatePriceField);
            });

            updatePriceField();
        }
    </script>
</body>
</html>