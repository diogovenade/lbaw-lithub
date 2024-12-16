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
        return Book::where('stock','>',0)->paginate(20);
    }

    public function scopePublishedBetween($query, $startDate, $endDate)
    {
    if ($startDate) {
        $query->where('pub_date', '>=', $startDate);
    }
    if ($endDate) {
        $query->where('pub_date', '<=', $endDate);
    }
    return $query;
    }

    
    public static function searchBooks(
        $query, 
        $orderBy = '', 
        $genres = [], 
        $languages = [], 
        $minPrice = null, 
        $maxPrice = null, 
        $startDate = null, 
        $endDate = null
    ) {
        $booksQuery = Book::whereRaw("tsvector @@ plainto_tsquery('english', ?)", [trim($query)]);
    
        // Genre filtering
        if (!empty($genres)) {
            $booksQuery->whereHas('categories', function($q) use ($genres) {
                $q->whereIn('id', $genres);
            });
        }
    
        // Language filtering
        if (!empty($languages)) {
            $booksQuery->whereIn('language', $languages);
        }
    
        // Apply price filters if set
        if ($minPrice !== null) {
            $booksQuery->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null) {
            $booksQuery->where('price', '<=', $maxPrice);
        }
    
        // Apply date filters
        if ($startDate) {
            $booksQuery->where('pub_date', '>=', $startDate);
        }
        if ($endDate) {
            $booksQuery->where('pub_date', '<=', $endDate);
        }
    
        // Apply ordering based on the $orderBy parameter
        switch ($orderBy) {
            case 'price_asc':
                $booksQuery->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $booksQuery->orderBy('price', 'desc');
                break;
            case 'title_asc':
                $booksQuery->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $booksQuery->orderBy('title', 'desc');
                break;
            case 'pub_date_asc':
                $booksQuery->orderBy('pub_date', 'asc');
                break;
            case 'pub_date_desc':
                $booksQuery->orderBy('pub_date', 'desc');
                break;
            default:
                $booksQuery->orderByRaw("ts_rank(tsvector, plainto_tsquery('english', ?)) DESC", [trim($query)]);
        }
    
        return $booksQuery->paginate(20);
    }    
    
}
