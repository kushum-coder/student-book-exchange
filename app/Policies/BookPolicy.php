<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    /**
     * Only the owner or an admin can edit a book.
     */
    public function update(User $user, Book $book): bool
    {
        return $user->id === $book->user_id || $user->isAdmin();
    }

    /**
     * Only the owner or an admin can delete a book.
     */
    public function delete(User $user, Book $book): bool
    {
        return $user->id === $book->user_id || $user->isAdmin();
    }
}