<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\BelongsToManyRelationship;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
    ];

    public function author(){   //Author of the review
        return $this
            ->belongsTo(User::class);
    }

    public function book()  {
        return $this
            ->belongsTo(Book::class);
    }

}
