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
        'quantity',
    ];

    public function owner() { // user who owns this cart item
        return $this->belongsTo(User::class);
    }

    public function book() { // book in cart item
        return $this->belongsTo(Book::class);
    }
}
