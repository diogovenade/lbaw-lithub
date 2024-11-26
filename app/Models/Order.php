<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\OrderBook;



class Order extends Model
{
    use HasFactory;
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

    public function orderBooks()
    {
<<<<<<< HEAD
        return $this->hasMany(OrderBook::class);
=======
    return $this->hasMany(OrderBook::class, 'order_id');
>>>>>>> 2c20e9cd98e6693a22de04ff205e45d0a54bc41b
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
}
