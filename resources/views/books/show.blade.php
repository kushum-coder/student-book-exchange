@extends('layouts.app')

@section('title', $book->title . ' · Student Book Exchange')

@section('content')
<a href="{{ route('books.index') }}" class="back-link">← Back to books</a>

<div class="book-detail">
    <div class="book-detail-cover">
        @if ($book->image)
            <img src="{{ asset('storage/' . $book->image) }}" alt="Cover of {{ $book->title }}">
        @else
            <span aria-hidden="true">{{ strtoupper(substr($book->title, 0, 1)) }}</span>
        @endif
    </div>

    <div class="book-detail-info">
        <span class="badge badge-{{ $book->listing_type }}">
            {{ \App\Models\Book::LISTING_TYPES[$book->listing_type] }}
        </span>

        <h1>{{ $book->title }}</h1>
        <p class="book-author">by {{ $book->author }}</p>

        <p class="detail-price">
            {{ $book->price ? 'Rs ' . number_format($book->price) : 'Available for exchange' }}
        </p>

        <table class="detail-table">
            <tr>
                <th>Condition</th>
                <td>{{ \App\Models\Book::CONDITIONS[$book->condition] }}</td>
            </tr>
            @if ($book->isbn)
                <tr>
                    <th>ISBN</th>
                    <td>{{ $book->isbn }}</td>
                </tr>
            @endif
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($book->status) }}</td>
            </tr>
            <tr>
                <th>Listed by</th>
                <td>{{ $book->user->name }}</td>
            </tr>
            <tr>
                <th>Listed</th>
                <td>{{ $book->created_at->diffForHumans() }}</td>
            </tr>
        </table>

        @if ($book->description)
            <h3>Description</h3>
            <p class="detail-description">{{ $book->description }}</p>
        @endif

        @can('update', $book)
            <div class="book-actions">
                <a href="{{ route('books.edit', $book) }}" class="btn">Edit</a>

                <form method="POST" action="{{ route('books.destroy', $book) }}"
                      onsubmit="return confirm('Delete this listing? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        @endcan
    </div>
</div>
@endsection