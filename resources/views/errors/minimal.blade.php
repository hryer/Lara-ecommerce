{{-- Stand-alone error page: no database, session or auth calls, so it renders even when those are down. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>@yield('title') · Orizin</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@include('partials.icons')
<header class="site-header">
    <div class="container">
        <a class="brand" href="{{ url('/') }}" aria-label="Orizin home">
            <svg class="brand-mark" aria-hidden="true"><use href="#i-logo"/></svg>
            <span>Ori<b>zin</b></span>
        </a>
    </div>
</header>
<main id="main">
    <div class="container error-page">
        <div>
            <div class="error-code" aria-hidden="true">@yield('code')</div>
            <h1>@yield('title')</h1>
            <p>@yield('message')</p>
            <div class="btn-row">
                <a class="btn btn-primary" href="{{ url('/') }}">Go to the home page</a>
                <a class="btn" href="{{ url('/store') }}">Browse the store</a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
