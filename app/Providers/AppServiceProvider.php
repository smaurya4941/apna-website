<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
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
            request()->server('HTTP_X_FORWARDED_PROTO') === 'https'
        ) {
            URL::forceScheme('https');
        }

        // The config cache must hold the defaults only. With saved settings baked in,
        // clearing one in the admin panel would have no effect until the next deploy.
        if (! $this->app->runningConsoleCommand('config:cache', 'optimize')) {
            try {
                Setting::applyToConfig();
            } catch (Throwable) {
                // The database is not ready yet (first install): keep the defaults.
            }
        }

        // Leads, files, settings and users. Everything else is open to editors too.
        Gate::define('admin-only', fn (User $user) => $user->isAdmin());

        Password::defaults(fn () => Password::min(10));

        // Times are stored in UTC and shown to the team in local time.
        Carbon::macro('forStaff', fn () => $this->copy()->setTimezone(config('app.display_timezone')));

        View::composer(['partials.footer', 'partials.enquiry-form', 'sections.services'], function ($view) {
            $view->with('serviceGroups', Service::grouped());
        });
    }
}
