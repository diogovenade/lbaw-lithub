<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())->get();
        return view('notifications.index', compact('notifications'));
    }

    public function delete(Request $request)
    {
        $notification = Notification::find($request->id);
        if (isset($notification)){
            $notification->delete();
        }
        return redirect()->back();
    }
}