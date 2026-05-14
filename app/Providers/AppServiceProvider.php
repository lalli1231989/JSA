<?php

namespace App\Providers;

use App\Models\CertificateBatch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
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
        View::composer('layouts.navigation', function ($view) {
            if (!Auth::check()) {
                return;
            }

            if (!Schema::hasTable('certificate_batches') || !Schema::hasTable('certificate_numbers')) {
                $view->with('lowStockCount', 0);
                return;
            }

            $batches = CertificateBatch::query()
                ->withCount([
                    'numbers as available_count' => fn ($query) => $query->where('status', 'available'),
                ])
                ->get();

            $lowStockCount = $batches
                ->filter(fn ($batch) => (int) $batch->available_count <= (int) $batch->low_stock_threshold)
                ->count();

            $view->with('lowStockCount', $lowStockCount);
        });
    }
}
