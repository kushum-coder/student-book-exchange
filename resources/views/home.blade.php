@extends('layouts.app')

@section('title', 'Home · Student Book Exchange')

@section('content')
<section class="hero">
    {{-- Two small bats (decoration only) --}}
    <svg class="hero-bat hero-bat-1" viewBox="0 0 200 72" aria-hidden="true" focusable="false">
        <path d="M100 34 L93 24 L91 37 C78 30 56 21 28 20 C16 20 6 25 0 33 C13 33 22 40 24 50 C32 42 43 44 48 55 C56 47 67 49 72 60 C80 53 89 55 95 63 L100 70 L105 63 C111 55 120 53 128 60 C133 49 144 47 152 55 C157 44 168 42 176 50 C178 40 187 33 200 33 C194 25 184 20 172 20 C144 21 122 30 109 37 L107 24 Z"/>
    </svg>
    <svg class="hero-bat hero-bat-2" viewBox="0 0 200 72" aria-hidden="true" focusable="false">
        <path d="M100 34 L93 24 L91 37 C78 30 56 21 28 20 C16 20 6 25 0 33 C13 33 22 40 24 50 C32 42 43 44 48 55 C56 47 67 49 72 60 C80 53 89 55 95 63 L100 70 L105 63 C111 55 120 53 128 60 C133 49 144 47 152 55 C157 44 168 42 176 50 C178 40 187 33 200 33 C194 25 184 20 172 20 C144 21 122 30 109 37 L107 24 Z"/>
    </svg>

    <h1>Swap books, not money.</h1>
    <p>Buy, sell and exchange second-hand books with students at your college.</p>
    <div class="hero-buttons">
        <a href="{{ route('books.index') }}" class="btn">Browse Books</a>
        <a href="{{ route('books.create') }}" class="btn btn-outline">Sell a Book</a>
    </div>
</section>

<section class="features">
    <div class="card">
        <h3>
            <svg class="feature-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            Scan the ISBN
        </h3>
        <p>Enter a book's ISBN and its details fill in automatically.</p>
    </div>
    <div class="card">
        <h3>
            <svg class="feature-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>
            </svg>
            Snap a photo
        </h3>
        <p>Take a picture of your book straight from your phone camera.</p>
    </div>
    <div class="card">
        <h3>
            <svg class="feature-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>
            </svg>
            Request a book
        </h3>
        <p>Found what you need? Send a request to the owner in one click.</p>
    </div>
</section>
@endsection