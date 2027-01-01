@extends('layouts.app')

@section('title', 'Home · Student Book Exchange')

@section('content')
<section class="hero">
    <h1>Swap books, not money.</h1>
    <p>Buy, sell and exchange second-hand books with students at your college.</p>
    <div class="hero-buttons">
        <a href="{{ route('books.index') }}" class="btn">Browse Books</a>
        <a href="#" class="btn btn-outline">Sell a Book</a>
    </div>
</section>

<section class="features">
    <div class="card">
        <h3>🔍 Scan the ISBN</h3>
        <p>Enter a book's ISBN and its details fill in automatically.</p>
    </div>
    <div class="card">
        <h3>📷 Snap a photo</h3>
        <p>Take a picture of your book straight from your phone camera.</p>
    </div>
    <div class="card">
        <h3>🤝 Request a book</h3>
        <p>Found what you need? Send a request to the owner in one click.</p>
    </div>
</section>
@endsection