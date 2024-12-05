<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $table = 'author'; // Explicitly define table name
    public $timestamps = false; // Disable default timestamps

    protected $fillable = [
        'name',
        'biography',
        'picture',
    ];

    /**
     * Define the relationship between an author and their books.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function books()
{
    return $this->belongsToMany(Book::class, 'authorship', 'author_id', 'book_id');
}


    /**
     * Search for authors by a given query.
     *
     * @param string $query
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function searchAuthors($query)
    {
        $query = trim($query);

        return self::whereRaw("tsvector @@ plainto_tsquery('english', ?)", [$query])
            ->orderByRaw("ts_rank(tsvector, plainto_tsquery('english', ?)) DESC", [$query])
            ->paginate(20);
    }

    /**
     * Get the author's picture or return a default if not set.
     *
     * @return string
     */
    public function getPicture()
    {
        return $this->picture ?? url('images/default_author.png');
    }
}