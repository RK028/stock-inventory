<?php

namespace App\Providers;

use App\Models\Product;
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
        // Render pagination links with Bootstrap 5 markup.
        Paginator::useBootstrapFive();

        // Data for the low stock alert, loaded only on pages that include the partial.
        View::composer('partials.low-stock-alert', function ($view) {
            $view->with([
                'lowStockThreshold' => Product::lowStockThreshold(),
                'lowStockProducts' => Product::lowStock()
                    ->orderBy('stock_on_hand')
                    ->orderBy('name')
                    ->get(['id', 'name', 'code', 'stock_on_hand']),
            ]);
        });
    }
}
