<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    use HasFactory;
    protected $table = 'publisher';
    public $timestamps  = false;

    protected $fillable = [
        'name',
    ];

    public function books() // books published by this publisher
    {
        return $this->hasMany(Book::class);
    }

    public static function publishers()
    {
        return Publisher::all()->pluck('name');
    }
}
