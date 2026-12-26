<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        if (
            app()->environment('production') ||
            request()->header('x-forwarded-proto') === 'https' ||
            request()->server('HTTP_X_FORWARDED_PROTO') === 'https' ||
            str_contains(request()->getHost(), 'render.com')
        ) {
            URL::forceScheme('https');
        }

        try {
            Setting::applyToConfig();
        } catch (Throwable) {
            // The database is not ready yet (first install or image build): keep the defaults.
        }

        View::composer(['partials.footer', 'sections.hero', 'sections.services'], function ($view) {
            $view->with('allServices', Service::listed());
        });
    }
}
