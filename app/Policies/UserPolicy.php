<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Book;


class UserPolicy
{

    public function showAdmin(User $user): bool
    {
        return $user->is_admin;
    }

    public function manageBook(User $user): bool
    {
        return $user->is_admin;
    }

    public function searchUser(User $user): bool
    {
        return $user->is_admin;
    }

    public function editBook(User $user, int $id)
    {
        if (!$user->is_admin){
            return false;
        }

        return Book::where('id', $id)->exists();
    }

}