<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Book;
use App\Models\Review;



class ReviewPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function store(User $user, Book $book){
        return $user->hasReceivedBook($book->id);
    }

    public function delete(User $user, Review $review) {
        return $review->user->id === $user->id;
    }

    public function update(User $user, Review $review) {
        return $review->user->id === $user->id;
    }
}
