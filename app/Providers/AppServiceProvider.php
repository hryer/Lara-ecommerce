<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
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
        // The app runs behind a reverse proxy that strips a path prefix
        // (e.g. /demo/orizin-gamestores) and terminates TLS. Build every URL
        // (url(), asset(), route(), redirects, pagination) from APP_URL so
        // they keep the prefix and the https scheme.
        $appUrl = rtrim((string) config('app.url'), '/');
        if ($appUrl !== '') {
            URL::forceRootUrl($appUrl);
            if (str_starts_with($appUrl, 'https://')) {
                URL::forceScheme('https');
            }
        }

        // Pagination links: build them from the (prefixed) root URL too.
        Paginator::currentPathResolver(fn () => url()->current());

        // The views were written for Bootstrap 3.
        Paginator::useBootstrapThree();
    }
}
