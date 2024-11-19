<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;
    protected $table = 'country';
    public $timestamps  = false;

    protected $fillable = [
        'name',
        'phone_prefix',
    ];

    public function orders() // orders that ship to this country
    {
        return $this->hasMany(Order::class);
    }
}
