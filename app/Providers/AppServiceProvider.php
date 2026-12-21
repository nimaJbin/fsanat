<?php

namespace App\Providers;

use App\Queries\Admin\GetAdminNavigation;
use App\Services\Cart\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.admin.authenticated', function ($view): void {
            $user = request()->user();

            $view->with('adminNavigation', $user ? app(GetAdminNavigation::class)($user) : []);
        });

        View::composer('public.partials.header', function ($view): void {
            $view->with('cartCount', app(Cart::class)->count());
        });
    }
}
