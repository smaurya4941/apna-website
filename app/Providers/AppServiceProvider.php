<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\RetryingMySqlConnector;
use App\Support\Seo;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        // Laravel looks for this name before it uses its own MySQL connector.
        $this->app->bind('db.connector.mysql', RetryingMySqlConnector::class);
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

        // Always on our own address, whatever address the request claims to use.
        ResetPassword::createUrlUsing(fn (User $user, string $token) => Seo::route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()]));

        // Enough for honest mistakes and shared connections, too few for a spam program.
        RateLimiter::for('enquiries', fn (Request $request) => array_map(
            fn (Limit $limit) => $limit->by($limit->decaySeconds.':'.$request->ip())->response(fn () => back()->withInput()->withErrors([
                'limit' => 'We received several messages from your connection. Please wait a few minutes, or call us at '.config('company.phone').'.',
            ])),
            [Limit::perMinutes(10, 10), Limit::perDay(50)],
        ));

        Password::defaults(fn () => Password::min(10));

        // Times are stored in UTC and shown to the team in local time.
        Carbon::macro('forStaff', fn () => $this->copy()->setTimezone(config('app.display_timezone')));

        View::composer(['partials.navbar', 'partials.footer', 'partials.enquiry-form'], function ($view) {
            $view->with('serviceGroups', Service::grouped());
        });
    }
}
