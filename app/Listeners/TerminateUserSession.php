<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Session;
use App\Events\userTypeChanged;
use App\Models\User;
use Illuminate\Support\Facades\File;

class TerminateUserSession
{
    public function __construct()
    {
        //
    }

    public function handle(object $event): void
    {
        $userId = $event->user->id;
        $sessionFiles = File::allFiles(storage_path('framework/sessions'));
        foreach ($sessionFiles as $file) {
            $sessionData = File::get($file);
            
            $session = unserialize($sessionData);

            if ((!isset($session['user_id'])) || isset($session['user_id']) && $session['user_id'] == $userId) {
                $sessionId = basename($file);
                \Session::getHandler()->destroy($sessionId);
                File::delete($file);
            }
        }
    }
}
