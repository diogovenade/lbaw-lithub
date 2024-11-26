<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'status',
        'shipping_date',
        'delivery_date',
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
    return $this->hasMany(OrderBook::class, 'order_id');
    }

    public function payment() // payment information of the order
    {
        return $this->belongsTo(Payment::class);
    }
}
