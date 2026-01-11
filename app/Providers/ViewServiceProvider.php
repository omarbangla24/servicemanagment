<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\View;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Using View Composer to share data to all views
        View::composer('*', function ($view) {
            $systemData = SystemSetting::first();
            $view->with('systemData', $systemData);
        });
    }
}
