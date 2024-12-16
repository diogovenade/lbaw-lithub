<?php

namespace App\Policies;

use App\Models\User;

class SearchPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function adminSearch(User $user){
        return $user->is_admin;
    }
}
