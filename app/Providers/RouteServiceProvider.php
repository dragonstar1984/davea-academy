<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->routes(function () {

            // RUTE WEB NORMALE
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // RUTE ADMIN (FĂRĂ middleware admin)
            Route::middleware(['web', 'auth'])
                ->prefix('admin')
                ->group(base_path('routes/admin.php'));

            // RUTE API
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // RUTE AUTH (Laravel Breeze)
            Route::middleware('web')
                ->group(base_path('routes/auth.php'));
        });
    }
}