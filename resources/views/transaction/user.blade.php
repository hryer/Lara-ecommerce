@extends('layouts.app')

@section('title', 'My games')

@section('content')
    @php
        // One card per game, even when it was bought in several orders.
        $library = [];
        foreach ($transactions as $transaction) {
            foreach ($transaction->games as $g) {
                if (!isset($library[$g->id])) {
                    $library[$g->id] = ['game' => $g, 'copies' => 0, 'first' => $transaction->created_at];
                }
                $library[$g->id]['copies'] += $g->pivot->quantity;
                if ($transaction->created_at < $library[$g->id]['first']) {
                    $library[$g->id]['first'] = $transaction->created_at;
                }
            }
        }
    @endphp

    <div class="page-head">
        <div>
            <span class="eyebrow">Library</span>
            <h1>My games</h1>
            <p>{{ count($library) }} {{ \Illuminate\Support\Str::plural('game', count($library)) }} from {{ $transactions->count() }} {{ \Illuminate\Support\Str::plural('order', $transactions->count()) }}.</p>
        </div>
        <a class="btn" href="{{ url('/store') }}"><svg class="icon" aria-hidden="true"><use href="#i-bag"/></svg>Find more games</a>
    </div>

    @if (count($library) === 0)
        <div class="empty">
            <svg class="icon" aria-hidden="true"><use href="#i-grid"/></svg>
            <h2>Your library is empty</h2>
            <p>Games you buy show up here right after checkout.</p>
            <a class="btn btn-primary" href="{{ url('/store') }}">Browse the store</a>
        </div>
    @else
        <div class="game-grid">
            @foreach ($library as $item)
                @include('partials.game-card', [
                    'g' => $item['game'],
                    'owned' => true,
                    'sub' => $item['copies'].' '.\Illuminate\Support\Str::plural('copy', $item['copies']).' · bought '.$item['first']?->format('j M Y'),
                ])
            @endforeach
        </div>
    @endif
@endsection
