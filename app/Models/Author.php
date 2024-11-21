<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;
    protected $table = 'author';
    public $timestamps  = false;

    protected $fillable = [
        'name',
        'biography',
        'picture',
    ];

    public function books() // books written by this author
    {
        return $this
            ->hasMany(Book::class)
            ->withPivot('authorship');
    }

    public static function searchAuthors($query)
    {
        return self::whereRaw("tsvector @@ plainto_tsquery('english', ?)", [trim($query)])
        ->orderByRaw("ts_rank(tsvector, plainto_tsquery('english', ?)) DESC", [trim($query)])
        ->get();
    }
}
