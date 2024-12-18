<?php

namespace App\Policies;

use App\Models\User;


class OrderPolicy
{

    public function showAdmin(User $user): bool
    {
        return $user->is_admin;
    }

    public function list(User $user, $id): bool
    {
        $userWithOrders = User::find($id);
        return $user->is_admin && ( $userWithOrders != null) && $userWithOrders->id !== $user;
    }

    public function addBook(User $user): bool
    {
        return $user->is_admin;
    }

    public function searchUsers(User $user): bool
    {
        return $user->is_admin;
    }

    public function updateActive(User $user)
    {
        return $user->is_admin;
    }

}