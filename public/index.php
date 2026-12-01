<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Behind the edge proxy the app is public at APP_URL (e.g.
// https://madlabs.tech/demo/orizin-gamestores) but the proxy strips the
// prefix. Re-add it to the request so that every URL Laravel derives from the
// request itself (back(), url()->previous(), intended redirects) carries the
// public scheme, host and prefix; routing still sees the unprefixed path.
(function () {
    $appUrl = getenv('APP_URL') ?: '';
    $parts = $appUrl !== '' ? parse_url($appUrl) : false;
    if (! $parts || empty($parts['host'])) {
        return;
    }
    $base = rtrim(getenv('BASE_PATH') ?: ($parts['path'] ?? ''), '/');
    $_SERVER['HTTP_HOST'] = $parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
    $_SERVER['SERVER_NAME'] = $parts['host'];
    $https = ($parts['scheme'] ?? 'http') === 'https';
    $_SERVER['HTTPS'] = $https ? 'on' : 'off';
    $_SERVER['SERVER_PORT'] = $parts['port'] ?? ($https ? 443 : 80);
    unset($_SERVER['HTTP_X_FORWARDED_HOST'], $_SERVER['HTTP_X_FORWARDED_PORT'], $_SERVER['HTTP_X_FORWARDED_PROTO'], $_SERVER['HTTP_X_FORWARDED_PREFIX']);
    if ($base !== '' && isset($_SERVER['REQUEST_URI'])) {
        $_SERVER['REQUEST_URI'] = $base.$_SERVER['REQUEST_URI'];
        $_SERVER['SCRIPT_NAME'] = $base.'/index.php';
        $_SERVER['PHP_SELF'] = $base.'/index.php';
    }
})();

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
