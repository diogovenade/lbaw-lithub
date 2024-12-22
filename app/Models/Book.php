<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\FileController;
use App\Models\Wishlist;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;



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
        'is_sold',
        'cover'
    ];

    public function wishUsers() // users who wish this book
    {
        return $this
            ->hasMany(Wishlist::class);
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


    public function getCoverImage()
    {
        return FileController::get('cover', $this->id);
    }
    public function discount()
    {
        return $this->belongsTo(Discount::class);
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
        $booksQuery = Book::query();
    
        if (!empty($query)) {
            $booksQuery->whereRaw("tsvector @@ plainto_tsquery('english', ?)", [trim($query)]);
        }
    
        // Check for the apply_filters flag
        $applyFilters = request()->input('apply_filters', false);
    
        // If both genres and languages are empty and apply_filters is true, return no results
        if ($applyFilters && (empty(array_filter($genres)) || empty(array_filter($languages)))) {
            return collect([]);
        }
    
        // Include all genres if none are explicitly selected
        if (!empty($genres)) {
            $booksQuery->whereHas('categories', function ($q) use ($genres) {
                $q->whereIn('id', $genres);
            });
        }
    
        // Include all languages if none are explicitly selected
        if (!empty($languages)) {
            $booksQuery->whereIn('language', $languages);
        }
    
        // Apply price filters
        if ($minPrice !== null) $booksQuery->where('price', '>=', $minPrice);
        if ($maxPrice !== null) $booksQuery->where('price', '<=', $maxPrice);
    
        // Apply date filters
        if ($startDate) $booksQuery->where('pub_date', '>=', $startDate);
        if ($endDate) $booksQuery->where('pub_date', '<=', $endDate);
    
        // Apply ordering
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

    public static function adminSearchBook($query, $booksToInclude)
    {
        $query = trim($query);

        $books = Book::query();
    
        if (!empty($query)) {
            $books->whereRaw("tsvector @@ plainto_tsquery('english', ?)", [$query])
                  ->orderByRaw("ts_rank(tsvector, plainto_tsquery('english', ?)) DESC", [$query]);
        }
    
        $books->orderByRaw("stock ASC");
    
        if ($booksToInclude === 'Hidden') {
            $books->where('is_sold', false);
        } else if ($booksToInclude === 'Visible') {
            $books->where('is_sold', true);
        } else if ($booksToInclude === 'Discounted'){
            $books->whereRaw('discount_id IS NOT NULL');
        }
        return $books;
    }

    public static function adminListBook($booksToInclude)
    {
        $query = Book::query();
        if ($booksToInclude === 'Hidden') {
            $query->where('is_sold', false);
        } else if ($booksToInclude === 'Visible') {
            $query->where('is_sold', true);
        } else if ($booksToInclude === 'Discounted') {
            $query->whereNotNull('discount_id');
        }

        return $query->orderBy('stock', 'asc')->orderby('title', 'asc')->paginate(20);
    }

    public function updateNotSold()
    {
        try{
            Wishlist::where('book_id',$this->id)
            ->delete();

            CartItem::where('book_id',$this->id)
            ->delete();

            return response()->json(['success' => true, 'message' => 'Wishlist item removed successfully']);
        }catch(e){
            return response()->json(['success' => false, 'message' => 'failed in removing from wishlist']);

        }
    }
}