<?php

namespace App\Policies;

use App\Models\User;

class CartItemPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function show(User $user){
        return !$user->is_admin;
    }

    public function manage(User $user){
        return isset($user);
    }
}
