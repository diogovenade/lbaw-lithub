<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Book;


class FilePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function upload(User $user, String $type, $id) {
        \Log::debug($user);
        \Log::debug($type);
        \Log::debug($id);

        if ($type === 'cover'){
            return $user->is_admin;
        }else if( $type === 'author'){
            return $user->is_admin;
        }else if ( $type === 'profle'){
            return $id === $user->id;
        }
        
        return false;
    }
}
