<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\OrderBook;
use Illuminate\Support\Facades\Auth;


class Order extends Model
{
    use HasFactory;
    public $timestamps  = false;

    protected $fillable = [
        'status',
        'shipping_date',
        'delivery_date',
        'created_at',
        'updated_at',
        'address',
        'zip_code',
        'nif',
        'phone',
        'amount',
        'user_id',
        'payment_id'
    ];
    

    public function user() // user who made the order
    {
        return $this->belongsTo(User::class);
    }

    public function country() // country that the order ships to
    {
        return $this->belongsTo(Country::class);
    }

    public function order_Books()
    {
        return $this->hasMany(OrderBook::class);

    }

    public function orderBooks()
    {
        return $this->hasMany(OrderBook::class, 'order_id');

    }


    public function payment() // payment information of the order
    {
        return $this->belongsTo(Payment::class);
    }

    public static function activeOrders($id)
    {
        return Order::where('user_id','=',$id)
            ->where('status','!=','Delivered')
            ->where('status','!=','Cancelled')
            ->get();
    }

    public static function adminOrderSearch(string $ordersToInclude) {
        $res = Order::where('user_id', '<>', Auth::id());
        if ($ordersToInclude === 'Pending')
        {
            $res = $res->where('status', 'Pending');
        
        }else if ($ordersToInclude === 'Shipped')
        {
            $res = $res->where('status', 'Shipped');
        }
        else if($ordersToInclude == 'Delivered')
        {
            $res = $res->where('status', 'Delivered');
        }
        else if($ordersToInclude == 'Active')
        {
            $res = $res->where('status', 'Active');
        }
        else if($ordersToInclude == 'Canceled')
        {
            $res = $res->where('status', 'Canceled');
        }
        return $res->orderByRaw('created_at DESC');
    }
}
