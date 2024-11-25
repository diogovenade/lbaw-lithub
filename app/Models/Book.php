<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $table = 'book';
    public $timestamps  = false;

    protected $fillable = [
        'isbn',
        'title',
        'synopsis',
        'price',
        'stock',
        'pub_date',
        'width',
        'height',
        'thickness',
        'binding',
        'language',
    ];

    public function wishUsers() // users who wish this book
    {
        return $this
            ->belongsToMany(User::class)
            ->withPivot('wish_list');
    }

    public function cartItems() // cart items that contain this book
    {
        return $this->hasMany(CartItem::class);
    }

    public function categories() // categories of the book
    {
        return $this->belongsToMany(Category::class, 'categorization');
    }

    public function publisher() // publisher of the book
    {
        return $this->belongsTo(Publisher::class);
    }

    public function authors() // authors of the book
    {
        return $this->belongsToMany(Author::class, 'authorship');
    }

    public function orderBooks() // order books that contain this book
    {
        return $this->hasMany(OrderBook::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }
    public static function mainPageBooks()
    {
        return Book::all()->where('stock','>',0)->take(30);
    }

    
    public static function searchBooks($query)
    {
        return self::whereRaw("tsvector @@ plainto_tsquery('english', ?) AND stock > 0", [trim($query)])
            ->orderByRaw("ts_rank(tsvector, plainto_tsquery('english', ?)) DESC", [trim($query)])
            ->get();
    }
}
