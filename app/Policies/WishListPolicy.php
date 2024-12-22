<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Book;


class WishListPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function view(User $user){
        return !$user->is_admin;
    }

    public function add(User $user, Int $bookId) {
        $book = Book::find($bookId);
        return (!$user->is_admin) && isset($book);
    }
}
