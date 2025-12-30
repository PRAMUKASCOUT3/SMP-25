<?php

namespace App\Providers;

use App\Models\Rating;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View()->composer('*', function ($view) {
            $newReviewsCount = Rating::where('is_read', 0)->count();
            $view->with('newReviewsCount', $newReviewsCount);
        });
    }
}
