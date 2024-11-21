<?php

namespace App\Policies;

use Illuminate\Support\Facades\Auth;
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

    /**
     * Determine if a given search is valid to that user.
     */
    public function search(User $user, string $type, string $query): bool
    {
        return true;/**TODO */
        $userSearch = ($user !== NULL) and $user->is_admin and $type === 'Users';
        echo($userSearch);
        $normalSearch = ($type === 'Books') or ($type === 'Authors');
        $validQuery = trim($query) !== '';
        return ($userSearch or $normalSearch) and $validQuery;
    }
}
