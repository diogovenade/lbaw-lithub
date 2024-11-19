<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $table = 'payment';
    public $timestamps  = false;

    protected $fillable = [
        'payment_type',
        'iban',
        'account_id',
        'swift',
        'card_number',
        'phone',
    ];

    public function orders() // orders that use this payment information
    {
        return $this->hasMany(Order::class);
    }

}
