<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{

    public function showAdmin(User $user): bool
    {
        return $user->is_admin;
    }

}