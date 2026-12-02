@extends('layouts.admin')

@section('title', 'Games')

@section('admin')
    <div class="page-head">
        <div><h1>Games</h1><p>{{ $games->count() }} {{ \Illuminate\Support\Str::plural('game', $games->count()) }} in the catalogue.</p></div>
        <a class="btn btn-primary" href="{{ url('/newgame') }}"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg>Add game</a>
    </div>

    @if ($games->isEmpty())
        <div class="empty">
            <svg class="icon" aria-hidden="true"><use href="#i-gamepad"/></svg>
            <h2>No games yet</h2>
            <p>Add the first game to open the store.</p>
            <a class="btn btn-primary" href="{{ url('/newgame') }}">Add game</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table responsive">
                <thead>
                    <tr><th>Game</th><th>Genre</th><th class="num">Price</th><th>Release date</th><th class="actions"><span class="sr-only">Actions</span></th></tr>
                </thead>
                <tbody>
                @foreach ($games as $g)
                    <tr>
                        <td class="cell-main">
                            <div class="cell-title">
                                <img class="thumb" src="{{ asset($g->picture) }}" alt="">
                                <div><strong>{{ $g->name }}</strong><span>#{{ $g->id }}</span></div>
                            </div>
                        </td>
                        <td data-label="Genre"><span class="tag">{{ $g->genre?->name ?? '—' }}</span></td>
                        <td data-label="Price" class="num">@rupiah($g->price)</td>
                        <td data-label="Released" class="nowrap">{{ \Illuminate\Support\Carbon::parse($g->rdate)->format('j M Y') }}</td>
                        <td class="actions">
                            <div class="btn-row">
                                <a class="btn btn-sm" href="{{ url('/updategameview/'.$g->id) }}"><svg class="icon" aria-hidden="true"><use href="#i-edit"/></svg>Edit</a>
                                <a class="btn btn-sm btn-danger" href="{{ url('/deletegame/'.$g->id) }}" data-confirm="Delete “{{ $g->name }}”? It is also removed from past orders."><svg class="icon" aria-hidden="true"><use href="#i-trash"/></svg>Delete</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
