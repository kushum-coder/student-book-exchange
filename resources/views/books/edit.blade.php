@extends('layouts.app')

@section('title', 'Edit ' . $book->title . ' · Student Book Exchange')

@section('content')
<div class="form-card form-wide">
    <h1>Edit Listing</h1>
    <p class="form-subtitle">Update the details of your book.</p>

    <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('books._form')

        <button type="submit" class="btn btn-full">Save Changes</button>
    </form>

    <p class="form-footer"><a href="{{ route('books.show', $book) }}">Cancel</a></p>
</div>
@endsection