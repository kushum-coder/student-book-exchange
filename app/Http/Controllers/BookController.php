<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Show all available books.
     */
    public function index()
    {
        $books = Book::with('user')
            ->where('status', 'available')
            ->latest()
            ->paginate(9);

        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created book.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show one book's details.
     */
    public function show(Book $book)
    {
        $book->load('user');

        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing a book.
     */
    public function edit(Book $book)
    {
        //
    }

    /**
     * Update a book.
     */
    public function update(Request $request, Book $book)
    {
        //
    }

    /**
     * Delete a book.
     */
    public function destroy(Book $book)
    {
        //
    }
}