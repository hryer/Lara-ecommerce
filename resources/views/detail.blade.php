@extends('layouts.app')

@section('title', $game->name)

@section('content')
    <nav class="crumbs" aria-label="Breadcrumb">
        <a href="{{ url('/store') }}">Store</a><span aria-hidden="true">/</span>
        @if ($game->genre)
            <a href="{{ url('/store').'?'.http_build_query(['by' => 'genre', 'search' => $game->genre->name]) }}">{{ $game->genre->name }}</a><span aria-hidden="true">/</span>
        @endif
        <span aria-current="page">{{ $game->name }}</span>
    </nav>

    <div class="detail">
        <div class="detail-media">
            <img src="{{ asset($game->picture) }}" alt="Cover art for {{ $game->name }}" width="1280" height="720">
        </div>

        <div class="buy-box panel">
            @if ($game->genre)<span class="tag">{{ $game->genre->name }}</span>@endif
            <h1 class="mt-0" style="margin-top: var(--s-3)">{{ $game->name }}</h1>
            <p class="price price-lg">@rupiah($game->price)</p>

            <dl class="facts">
                <dt>Release date</dt>
                <dd>{{ \Illuminate\Support\Carbon::parse($game->rdate)->format('j F Y') }}</dd>
                <dt>Genre</dt>
                <dd>{{ $game->genre?->name ?? '—' }}</dd>
                <dt>Platform</dt>
                <dd>PC · digital key</dd>
            </dl>

            <form method="POST" action="{{ url('/cart') }}" class="form">
                {{ csrf_field() }}
                <input type="hidden" name="game_id" value="{{ $game->id }}">
                <div class="qty-row">
                    <div class="field {{ $errors->has('quantity') ? 'has-error' : '' }}">
                        <label for="quantity">Quantity</label>
                        <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="1000" inputmode="numeric" required @error('quantity') aria-invalid="true" aria-describedby="quantity-error" @enderror>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg>
                        Add to cart
                    </button>
                </div>
                @include('partials.field-error', ['name' => 'quantity'])
            </form>
            <p class="hint" style="margin: var(--s-4) 0 0">Buying more than one copy? Extra keys can be gifted to friends.</p>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="section" aria-labelledby="related-title" style="margin-top: var(--s-7)">
            <div class="section-head">
                <h2 id="related-title">More {{ $game->genre?->name }} games</h2>
            </div>
            <div class="game-grid">
                @foreach ($related as $g)
                    @include('partials.game-card', ['g' => $g])
                @endforeach
            </div>
        </section>
    @endif
@endsection
