@extends('layouts.app')

@section('title', 'Sell a Book · Student Book Exchange')

@section('content')
<div class="form-card form-wide">
    <h1>Sell a Book</h1>
    <p class="form-subtitle">List a book for sale or exchange.</p>

    <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
        @csrf

        @include('books._form')

        <button type="submit" class="btn btn-full">Publish Listing</button>
    </form>
</div>
@endsection