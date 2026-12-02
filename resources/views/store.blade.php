@extends('layouts.app')

@section('title', 'Store')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Store</span>
            <h1>Browse games</h1>
        </div>
    </div>

    <div class="store-layout">
        <aside class="filters" aria-label="Filters">
            <form action="{{ url('/store') }}" method="GET" role="search">
                <h2><label for="search">Search by name</label></h2>
                <div class="search-row">
                    <input id="search" name="search" type="search" placeholder="e.g. Outlast" value="{{ $by === 'name' ? $search : '' }}">
                    <input type="hidden" name="by" value="name">
                    <button class="btn btn-primary btn-icon" type="submit" aria-label="Search">
                        <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                    </button>
                </div>
            </form>

            <div class="genre-block">
                <h2>Genres</h2>
                <ul class="genre-list">
                    <li><a href="{{ url('/store') }}" @if (!$by) aria-current="true" @endif><span>All games</span><span>{{ $genres->sum('games_count') }}</span></a></li>
                    @foreach ($genres as $genre)
                        <li>
                            <a href="{{ url('/store').'?'.http_build_query(['by' => 'genre', 'search' => $genre->name]) }}" @if ($by === 'genre' && strcasecmp($search, $genre->name) === 0) aria-current="true" @endif>
                                <span>{{ $genre->name }}</span><span>{{ $genre->games_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <nav class="chips genre-chips" aria-label="Genres">
                <a class="chip" href="{{ url('/store') }}" @if (!$by) aria-current="true" @endif>All</a>
                @foreach ($genres as $genre)
                    <a class="chip" href="{{ url('/store').'?'.http_build_query(['by' => 'genre', 'search' => $genre->name]) }}" @if ($by === 'genre' && strcasecmp($search, $genre->name) === 0) aria-current="true" @endif>{{ $genre->name }}</a>
                @endforeach
            </nav>
        </aside>

        <section aria-labelledby="results-title">
            <div class="results-bar">
                <h2 id="results-title" class="sr-only">Results</h2>
                <span>{{ $games->total() }} {{ \Illuminate\Support\Str::plural('game', $games->total()) }}
                    @if ($by && $search !== '')
                        for <span class="tag tag-accent">{{ $by === 'genre' ? 'Genre' : 'Name' }}: {{ $search }}</span>
                    @endif
                </span>
                @if ($by)
                    <a href="{{ url('/store') }}">Clear filter</a>
                @endif
            </div>

            @if ($games->isEmpty())
                <div class="empty">
                    <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                    <h2>No games found</h2>
                    <p>@if ($search !== '') Nothing matches “{{ $search }}”. Check the spelling or browse all games instead. @else The catalogue is empty right now. @endif</p>
                    <a class="btn btn-primary" href="{{ url('/store') }}">Show all games</a>
                </div>
            @else
                <div class="game-grid">
                    @foreach ($games as $g)
                        @include('partials.game-card', ['g' => $g])
                    @endforeach
                </div>
                {{ $games->appends(['action' => request('action'), 'search' => request('search'), 'by' => request('by')])->links() }}
            @endif
        </section>
    </div>
@endsection
