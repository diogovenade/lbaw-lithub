<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class HeaderComposer
{
    public function compose(View $view)
    {
        $unreadNotificationsCount = 0;
        $cartCount = 0;

        if (Auth::check()) {
            $unreadNotificationsCount = Auth::user()->notifications()->where('is_read', false)->count();
            $cartCount = Auth::user()->cartItems()->sum('quantity');
        }

        $view->with([
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'cartCount' => $cartCount,
        ]);
    }
}