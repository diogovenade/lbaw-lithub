<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Http\Controllers\FileController;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'name',
        'password',
        'profile_picture',
        'address',
        'is_admin',
        'is_blocked',
        'unblock_appeal'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
    ];

    public function wishBooks() // books in wish list
    {
        return $this
            ->belongsToMany(Book::class)
            ->withPivot('wish_list');
    }

    public function cartItems() // items in cart
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders() // orders made by user
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public static function searchUsers($query, $usersToInclude, $currentUserId)
    {   
        $res = User::whereRaw("tsvector @@ plainto_tsquery('english', ?)", [trim($query)])
            ->where('id', '<>', $currentUserId)
            ->orderByRaw("ts_rank(tsvector, plainto_tsquery('english', ?)) DESC", [trim($query)]);
        
        if ($usersToInclude === 'Blocked') {
            // Filter for Blocked users
            $res = $res->where('is_blocked', true);
        } elseif ($usersToInclude === 'Normal') {
            // Filter for non-banned (normal) users
            $res = $res->where('is_blocked', false);
        }

        return $res->paginate(15);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function getProfileImage()
    {
        return FileController::get('profile', $this->id);
    }

    
    public function hasReceivedBook($bookId)
    {
        return $this->orders()
                    ->whereHas('orderBooks', function ($query) use ($bookId) {
                        $query->where('book_id', $bookId);
                    })
                    ->where('status', 'Delivered')
                    ->exists();
    }
}
