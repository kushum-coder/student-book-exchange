@extends('layouts.app')

@section('title', 'Browse Books · Student Book Exchange')

@section('content')
<div class="page-header">
    <h1>Browse Books</h1>
    <p>{{ $books->total() }} books available from students</p>
</div>

@if ($books->isEmpty())
    <div class="empty-state">
        <p>No books listed yet. Be the first to sell one!</p>
    </div>
@else
    <div class="book-grid">
        @foreach ($books as $book)
            <a href="{{ route('books.show', $book) }}" class="book-card">
                <div class="book-cover">
                    @if ($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" alt="Cover of {{ $book->title }}">
                    @else
                        <span>{{ strtoupper(substr($book->title, 0, 1)) }}</span>
                    @endif
                </div>

                <div class="book-info">
                    <span class="badge badge-{{ $book->listing_type }}">
                        {{ \App\Models\Book::LISTING_TYPES[$book->listing_type] }}
                    </span>

                    <h3>{{ $book->title }}</h3>
                    <p class="book-author">{{ $book->author }}</p>

                    <div class="book-meta">
                        <span class="price">
                            {{ $book->price ? 'Rs ' . number_format($book->price) : 'Exchange' }}
                        </span>
                        <span class="condition">{{ \App\Models\Book::CONDITIONS[$book->condition] }}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="pagination-wrap">
        {{ $books->links('pagination::bootstrap-4') }}
    </div>
@endif
@endsection