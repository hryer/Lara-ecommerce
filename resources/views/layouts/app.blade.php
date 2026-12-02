<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <meta name="theme-color" content="#0b0c14">
    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name', 'Orizin') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/space-grotesk-latin-700-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
@php
    $me = Auth::user();
    $role = $me?->role;
    $nav = function (string $pattern) { return request()->is($pattern) ? 'aria-current=page' : ''; };
@endphp
<body>
@include('partials.icons')
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header" data-open="false">
    <div class="container">
        <a class="brand" href="{{ url('/') }}" aria-label="Orizin home">
            <svg class="brand-mark" aria-hidden="true"><use href="#i-logo"/></svg>
            <span>Ori<b>zin</b></span>
        </a>

        <button type="button" class="btn btn-ghost btn-icon nav-toggle" aria-expanded="false" aria-controls="site-nav">
            <svg class="icon" aria-hidden="true"><use href="#i-menu"/></svg>
            <span class="sr-only">Menu</span>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="Main">
            <a class="nav-link" href="{{ url($me ? '/home' : '/') }}" {{ $nav('/') ?: $nav('home') }}>Home</a>
            <a class="nav-link" href="{{ url('/store') }}" {{ $nav('store') }}>Store</a>
            @if ($role === 'member' || $role === 'admin')
                <a class="nav-link" href="{{ url('/myGame') }}" {{ $nav('myGame') }}>My Games</a>
            @endif
            @if ($role === 'admin')
                <a class="nav-link" href="{{ url('/managegame') }}" {{ request()->is('managegame', 'newgame', 'updategameview/*', 'managegenre', 'newgenre', 'updategenreview/*', 'manageuser', 'newuser', 'editUser/*', 'transaction', 'transaction/*') ? 'aria-current=page' : '' }}>Admin</a>
            @endif

            <form class="nav-search" action="{{ url('/store') }}" method="GET" role="search">
                <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                <label class="sr-only" for="nav-search">Search games</label>
                <input id="nav-search" type="search" name="search" placeholder="Search games" value="{{ request()->is('store') && request('by') === 'name' ? request('search') : '' }}">
                <input type="hidden" name="by" value="name">
            </form>

            <div class="nav-actions">
                @guest
                    <a class="btn btn-ghost" href="{{ url('/login') }}">Log in</a>
                    <a class="btn btn-primary" href="{{ url('/register') }}">Create account</a>
                @else
                    <a class="btn btn-ghost btn-icon cart-link" href="{{ url('/cart') }}" aria-label="Cart, {{ $cartCount }} {{ \Illuminate\Support\Str::plural('item', $cartCount) }}">
                        <svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg>
                        @if ($cartCount > 0)<span class="badge-count" aria-hidden="true">{{ $cartCount }}</span>@endif
                    </a>
                    <details class="menu">
                        <summary>
                            <img class="avatar" src="{{ asset($me->pp) }}" alt="">
                            <span>{{ \Illuminate\Support\Str::words($me->name, 1, '') }}</span>
                        </summary>
                        <div class="menu-panel">
                            <div class="menu-head">
                                <strong>{{ $me->name }}</strong>
                                <span>{{ $me->email }} · {{ ucfirst($role) }}</span>
                            </div>
                            <a href="{{ url('/profile') }}"><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>Profile</a>
                            <a href="{{ url('/myGame') }}"><svg class="icon" aria-hidden="true"><use href="#i-grid"/></svg>My games</a>
                            <a href="{{ url('/cart') }}"><svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg>Cart</a>
                            @if ($role === 'admin')
                                <a href="{{ url('/transaction') }}"><svg class="icon" aria-hidden="true"><use href="#i-receipt"/></svg>View transactions</a>
                            @endif
                            <a href="{{ url('/logout') }}"><svg class="icon" aria-hidden="true"><use href="#i-logout"/></svg>Log out</a>
                        </div>
                    </details>
                @endguest
            </div>
        </nav>
    </div>
</header>

<main id="main">
    <div class="container">
        @if (session('status'))
            <div class="alert alert-success" role="status"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg><div>{{ session('status') }}</div></div>
        @endif
        @if (session('error'))
            <div class="alert alert-warning" role="alert"><svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg><div>{{ session('error') }}</div></div>
        @endif
        @yield('content')
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <a class="brand" href="{{ url('/') }}" aria-label="Orizin home">
            <svg class="brand-mark" aria-hidden="true"><use href="#i-logo"/></svg>
            <span>Ori<b>zin</b></span>
        </a>
        <nav aria-label="Footer">
            <a href="{{ url('/store') }}">Store</a>
            @auth
                <a href="{{ url('/myGame') }}">My games</a>
                <a href="{{ url('/profile') }}">Profile</a>
            @else
                <a href="{{ url('/login') }}">Log in</a>
                <a href="{{ url('/register') }}">Create account</a>
            @endauth
        </nav>
        <p class="mb-0">&copy; 2017&ndash;{{ date('Y') }} Orizin. A demo store: no real payments.</p>
    </div>
</footer>

<dialog class="confirm" id="confirm-dialog" aria-labelledby="confirm-title">
    <h2 id="confirm-title">Are you sure?</h2>
    <p data-confirm-text></p>
    <div class="btn-row">
        <button type="button" class="btn" data-confirm-cancel>Cancel</button>
        <a class="btn btn-danger-solid" href="#" data-confirm-go>Delete</a>
    </div>
</dialog>

<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
