<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\FileController;

class Author extends Model
{
    use HasFactory;

    protected $table = 'author';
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
        $authors = Author::query();
        if (!empty($query)) {
            $authors->whereRaw("tsvector @@ plainto_tsquery('english', ?)", [$query])
            ->orderByRaw("ts_rank(tsvector, plainto_tsquery('english', ?)) DESC", [$query]);
        }
        $authors->orderByRaw("name ASC");
        return $authors;
    }

    public function getProfileImage()
    {
        return FileController::get('author', $this->id);
    }
}