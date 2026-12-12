<?php

namespace App\Providers;
use App\Models\Product;
use App\Models\User;
use App\Policies\ProductPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}
    public function boot(): void
    {
        Gate::define('access-admin', fn (User $user) => $user->role === 'admin');
        Gate::policy(Product::class, ProductPolicy::class);
        \Illuminate\Support\Facades\View::composer(['products._card','products.show'], function ($view) {
            if (!request()->attributes->has('store.favoriteIds')) {
                request()->attributes->set('store.favoriteIds',auth()->check() ? auth()->user()->favorites()->pluck('products.id')->all() : []);
            }
            $view->with('favoriteIds',request()->attributes->get('store.favoriteIds'));
        });
    }
}
