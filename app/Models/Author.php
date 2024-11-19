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
}
