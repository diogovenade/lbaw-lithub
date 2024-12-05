<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Book;

class BookPolicy
{
    /**
     * Create a new policy instance.
     */
    public function editBook(User $user, Book $book): bool
    {
        return $user->is_admin;
    }
}
