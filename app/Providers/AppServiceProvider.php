<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            static $site = null;

            if ($site === null) {
                $defaults = [
                    'restaurant_name' => 'Royal Spice',
                    'tagline' => 'A Taste of Luxury',
                    'phone' => '',
                    'email' => '',
                    'address' => '',
                    'tax_percent' => config('restaurant.tax_percent'),
                    'opening_hours' => 'Daily 12:00 PM - 11:00 PM',
                    'years_experience' => '10',
                    'facebook' => '',
                    'instagram' => '',
                    'twitter' => '',
                    'map_embed_url' => '',
                ];

                try {
                    $site = array_merge(
                        $defaults,
                        array_filter(
                            Setting::pluck('value', 'key')->all(),
                            fn ($v) => $v !== null && $v !== ''
                        )
                    );
                } catch (\Throwable $e) {
                    $site = $defaults;
                }
            }

            $view->with('site', $site);
        });

        View::composer('layouts.app', function ($view) {
            try {
                $count = app(CartService::class)->count();
            } catch (\Throwable $e) {
                $count = 0;
            }

            $view->with('cartCount', $count);
        });
    }
}