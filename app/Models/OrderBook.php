<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderBook extends Model
{
    use HasFactory;
    protected $table = 'order_book';
    public $timestamps  = false;

    protected $fillable = [
        'order_id',
        'book_id',
        'quantity',
        'book_price',
    ];

    public function book() { // book in order book
        return $this->belongsTo(Book::class);
    }

    public function order() { // order that contains this order book
        return $this->belongsTo(Order::class);
    }
}
