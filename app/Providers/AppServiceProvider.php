<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\Support\Facades\View;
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

        // Pagination markup that matches the Orizin stylesheet.
        Paginator::defaultView('pagination::orizin');
        Paginator::defaultSimpleView('pagination::orizin');

        // @rupiah($amount) -> "Rp 299.000"
        // Registered lazily: resolving the compiler at boot needs the view
        // cache dir, which does not exist while the image is being built.
        $this->callAfterResolving('blade.compiler', function (BladeCompiler $blade) {
            $blade->directive('rupiah', fn ($amount) => "<?php echo 'Rp '.number_format((int) ($amount), 0, ',', '.'); ?>");
        });

        // Number of items in the session cart, for the header badge.
        View::composer('layouts.app', function ($view) {
            $count = 0;
            foreach ((array) session('cart', []) as $line) {
                $count += (int) ($line['quantity'] ?? 0);
            }
            $view->with('cartCount', $count);
        });
    }
}
