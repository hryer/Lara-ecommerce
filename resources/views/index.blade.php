@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        @if ($featured)
            <img src="{{ asset($featured->picture) }}" alt="" width="1280" height="720">
        @endif
        <div class="hero-body">
            <span class="eyebrow">@if ($featured) New release · {{ $featured->genre?->name }} @else Orizin game store @endif</span>
            <h1 id="hero-title">
                @if ($featured)
                    {{ $featured->name }}
                @else
                    Your next <em>favourite game</em> is here
                @endif
            </h1>
            <p>Horror, adventure, RPG and cosy simulations, all in one place. Browse the catalogue, add games to your cart and build your library.</p>
            <div class="btn-row">
                @if ($featured)
                    <a class="btn btn-primary btn-lg" href="{{ url('detail/'.$featured->id) }}">
                        Get it for @rupiah($featured->price)
                    </a>
                @endif
                <a class="btn btn-lg" href="{{ url('/store') }}">Browse the store <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="deals-title">
        <div class="section-head">
            <div>
                <span class="eyebrow">Deals</span>
                <h2 id="deals-title">Lowest price games</h2>
            </div>
            <a href="{{ url('/store') }}">See all games <span aria-hidden="true">→</span></a>
        </div>
        <div class="game-grid">
            @foreach ($lowestPrice as $g)
                @include('partials.game-card', ['g' => $g])
            @endforeach
        </div>
    </section>

    @if ($genres->isNotEmpty())
        <section class="section" aria-labelledby="genres-title">
            <div class="section-head">
                <h2 id="genres-title">Browse by genre</h2>
            </div>
            <div class="chips">
                @foreach ($genres as $genre)
                    <a class="chip" href="{{ url('/store').'?'.http_build_query(['by' => 'genre', 'search' => $genre->name]) }}">
                        {{ $genre->name }}&nbsp;<span class="subtle">{{ $genre->games_count }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section" aria-labelledby="new-title">
        <div class="section-head">
            <div>
                <span class="eyebrow">Fresh</span>
                <h2 id="new-title">Newest releases</h2>
            </div>
        </div>
        <div class="game-grid">
            @foreach ($newest as $g)
                @include('partials.game-card', ['g' => $g, 'sub' => 'Released '.\Illuminate\Support\Carbon::parse($g->rdate)->format('j M Y')])
            @endforeach
        </div>
    </section>

    <section class="section perks" aria-label="Why Orizin">
        <div class="perk"><svg class="icon" aria-hidden="true"><use href="#i-bolt"/></svg><div><strong>Instant library</strong><span>Games appear in My Games right after checkout.</span></div></div>
        <div class="perk"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg><div><strong>Fair prices</strong><span>Every game priced in rupiah, no hidden fees.</span></div></div>
        <div class="perk"><svg class="icon" aria-hidden="true"><use href="#i-shield"/></svg><div><strong>Demo store</strong><span>Nothing is charged: try the whole flow safely.</span></div></div>
    </section>
@endsection
