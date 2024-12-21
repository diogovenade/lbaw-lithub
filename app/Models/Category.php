<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $table = 'category';
    public $timestamps  = false;

    protected $fillable = [
        'name',
    ];

    public function books() // books with this category
    {
        return $this
            ->belongsToMany(Book::class)
            ->withPivot('categorization');
    }

    public static function genres() {
        return Category::all();
    }

    public static function categoryNames() {
        return Category::orderBy('name', 'asc')->pluck('name');
    }
}
