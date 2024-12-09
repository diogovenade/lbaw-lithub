<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\BelongsToManyRelationship;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;
    protected $table = 'review';
    public $timestamps  = false;

    protected $fillable = [
        'comment',
        'date',
        'rating',
        'user_id',
        'book_id',
    ];

    public function books()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->BelongsTo(User::class);
    }

}
