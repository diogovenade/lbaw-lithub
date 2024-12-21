<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory;
    protected $table = 'discount';
    public $timestamps = false;

    protected $fillable = [
        'start_date',
        'end_date',
        'percentage',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}