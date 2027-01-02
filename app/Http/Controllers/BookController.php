<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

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
     * Show the logged-in user's own listings.
     */
    public function mine()
    {
        $books = auth()->user()->books()->latest()->paginate(9);

        return view('books.mine', compact('books'));
    }

    /**
     * Show the "Sell a Book" form.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Save a new book listing.
     */
    public function store(BookRequest $request)
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book = $request->user()->books()->create($data);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Your book has been listed!');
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
     * Show the edit form (owner or admin only).
     */
    public function edit(Book $book)
    {
        Gate::authorize('update', $book);

        return view('books.edit', compact('book'));
    }

    /**
     * Save changes to a book (owner or admin only).
     */
    public function update(BookRequest $request, Book $book)
    {
        Gate::authorize('update', $book);

        $data = $this->prepareData($request);

        if ($request->hasFile('image')) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Listing updated.');
    }

    /**
     * Delete a book (owner or admin only).
     */
    public function destroy(Book $book)
    {
        Gate::authorize('delete', $book);

        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();

        return redirect()
            ->route('books.mine')
            ->with('success', 'Listing deleted.');
    }

    /**
     * Clean up the validated data before saving.
     */
    private function prepareData(BookRequest $request): array
    {
        $data = $request->validated();

        // Exchange books have no price
        if ($data['listing_type'] === 'exchange') {
            $data['price'] = null;
        }

        // The photo is handled separately
        unset($data['image']);

        return $data;
    }
}