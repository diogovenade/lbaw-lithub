<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;
    protected $table = 'cart_item';
    public $timestamps  = false;

    protected $fillable = [
        'user_id',
        'book_id',
        'quantity',
    ];

    public function owner() { // user who owns this cart item
        return $this->belongsTo(User::class, 'user_id');
    }

    public function book() { // book in cart item
        return $this->belongsTo(Book::class, 'book_id');
    }
}
