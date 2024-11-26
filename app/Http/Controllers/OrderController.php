<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function list($id) {
        if(!Auth::check()) {
            return redirect('/');

        }else{
            $user = Auth::user();
            if (!(($user->is_admin) || ((strval($user->id) === $desiredUserId))))
            {
                return redirect('/');
            }
            $desiredUser = User::findOrFail($id);
            $orders = Order::activeOrders(intval($id));
            if ($user->is_admin)
            {
                return view('pages.currentOrders',compact('orders','desiredUser'));

            }else{
                return view('pages.currentOrders',compact('orders','desiredUser'));

            }

        }
    }
}
