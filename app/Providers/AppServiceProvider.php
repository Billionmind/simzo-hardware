<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Support\QuoteCart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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

        View::composer('*', function ($view): void {
            if (! Schema::hasTable('settings')) {
                return;
            }

            $view->with('siteSettings', Setting::current());
        });

        View::composer('layouts.app', function ($view): void {
            $navCategories = collect();

            if (Schema::hasTable('categories')) {
                $navCategories = Category::active()
                    ->orderBy('sort_order')
                    ->limit(6)
                    ->get();
            }

            $view->with([
                'navCategories' => $navCategories,
                'quoteCount' => QuoteCart::totalQuantity(),
            ]);
        });
    }
}
