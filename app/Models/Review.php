<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function books()
    {
        return $this->hasOne(Book::class);
    }

    public function users()
    {
        return $this->hasOne(User::class);
    }
}
