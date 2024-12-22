<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Author;
use App\Models\Book;


class UserPolicy
{
    public function show(User $curruser,User $user): bool
    {
        return $user->id === $curruser->id;
    }


    public function showAdmin(User $user): bool
    {
        return $user->is_admin;
    }

    public function manageBook(User $user): bool
    {
        return $user->is_admin;
    }

    public function manageAuthor(User $user, $id): bool
    {
        if (isset($id)){
            return $user->is_admin && Author::find($id) !== null;
        }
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

    public function blockUser(User $admin, $id): bool{
        $user = User::find($id);
        return $admin->is_admin && isset($user) && $admin->id !== $id;
    }

    public function banUser(User $admin, $id): bool{
        $user = User::find($id);
        return $admin->is_admin && isset($user) && $admin->id !== $id;
    }

    public function toggleAdmin(User $admin, Int $id): bool{
        $user = User::find($id);
        return $admin->is_admin && isset($user) && $admin->id !== $id;
    }

    public function updateProfile(User $user, Int $id): bool{
        return $id === $user->id;
    }

    public function delete(User $user, Int $id) {
        return $user->is_admin || $id === $user->id;
    }

}