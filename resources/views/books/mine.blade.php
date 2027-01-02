@extends('layouts.app')

@section('title', 'My Books · Student Book Exchange')

@section('content')
<div class="page-header page-header-row">
    <div>
        <h1>My Books</h1>
        <p>You have {{ $books->total() }} {{ Str::plural('listing', $books->total()) }}.</p>
    </div>
    <a href="{{ route('books.create') }}" class="btn">Sell a Book</a>
</div>

@if ($books->isEmpty())
    <div class="empty-state">
        <svg class="empty-spider" viewBox="0 0 30 100" aria-hidden="true" focusable="false">
            <line x1="15" y1="0" x2="15" y2="68" stroke="#9d94a8" stroke-width="1"/>
            <g fill="none" stroke="#c3b3e6" stroke-width="1.6" stroke-linecap="round">
                <polyline points="12,74 6,70 2,73"/><polyline points="12,77 5,76 1,80"/>
                <polyline points="12,80 5,83 2,88"/><polyline points="13,83 8,88 7,93"/>
                <polyline points="18,74 24,70 28,73"/><polyline points="18,77 25,76 29,80"/>
                <polyline points="18,80 25,83 28,88"/><polyline points="17,83 22,88 23,93"/>
            </g>
            <circle cx="15" cy="72" r="3" fill="#c3b3e6"/>
            <ellipse cx="15" cy="80" rx="4.5" ry="5.5" fill="#c3b3e6"/>
        </svg>
        <p>You haven't listed any books yet.</p>
    </div>
@else
    <p class="hint" style="margin-bottom: 16px;">Click a book to view, edit or delete it.</p>

    <div class="book-grid">
        @foreach ($books as $book)
            <a href="{{ route('books.show', $book) }}" class="book-card">
                <div class="book-cover">
                    @if ($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" alt="Cover of {{ $book->title }}">
                    @else
                        <span aria-hidden="true">{{ strtoupper(substr($book->title, 0, 1)) }}</span>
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
                        <span class="condition">{{ ucfirst($book->status) }}</span>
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