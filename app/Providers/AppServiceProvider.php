<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\User;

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
        View::composer('*', function ($view) {

            $requestCount = User::where('is_active', false)
                ->where('role', 'patient')
                ->count();

            $view->with('requestCount', $requestCount);

        });
    }
}
