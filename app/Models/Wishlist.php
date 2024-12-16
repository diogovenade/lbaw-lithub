<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wishlist extends Model
{
    use HasFactory;
    protected $table = 'wish_list';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'book_id',
    ];

    public function owner() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function book() {
        return $this->belongsTo(Book::class, 'book_id');
    }

}
