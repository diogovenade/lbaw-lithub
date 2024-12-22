<?php
namespace App\Providers;
use Illuminate\Support\Facades\Gate;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Policies\SearchPolicy;
use App\Policies\UserPolicy;
use App\Policies\OrderPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\AuthorPolicy;
use App\Policies\FilePolicy;
use App\Policies\BookPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\CartItemPolicy;
use App\Policies\WishListPolicy;





class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Order::class => OrderPolicy::class,
        Author::class => AuthorPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
        //For a given authorize() get this controller abd call function X 
        Gate::define('adminSearch', [SearchPolicy::class, 'adminSearch']);
        Gate::define('list', [OrderPolicy::class, 'list']);
        Gate::define('adminOrderSearch', [OrderPolicy::class, 'showAdmin']);
        Gate::define('CancelOrder', [OrderPolicy::class, 'cancel']);
        Gate::define('toggleAdmin',[UserPolicy::class,'toggleAdmin']);
        Gate::define('blockUser',[UserPolicy::class,'toggleBlock']);
        Gate::define('deleteUser',[UserPolicy::class,'banUser']);
        Gate::define('showUser',[UserPolicy::class,'show']);
        Gate::define('updateProfile',[UserPolicy::class,'updateProfile']);
        Gate::define('alter',[CategoryPolicy::class,'alter']);
        Gate::define('addAuthor',[AuthorPolicy::class,'create']);
        Gate::define('editAuthor',[AuthorPolicy::class,'edit']);
        Gate::define('showCartItem',[CartItemPolicy::class,'show']);
        Gate::define('manageCartItem',[CartItemPolicy::class,'manage']);
        Gate::define('uploadImage',[FilePolicy::class,'upload']);
        Gate::define('removeImage',[FilePolicy::class,'remove']);
        Gate::define('editBook',[BookPolicy::class,'editBook']);
        Gate::define('storeReview',[ReviewPolicy::class,'store']);
        Gate::define('removeReview',[ReviewPolicy::class,'delete']);
        Gate::define('updateReview',[ReviewPolicy::class,'update']);
        Gate::define('viewWishlist',[WishListPolicy::class,'view']);
        Gate::define('manageWishList',[WishListPolicy::class,'add']);







    }
}
