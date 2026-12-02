@extends('layouts.admin')

@section('title', 'Genres')

@section('admin')
    <div class="page-head">
        <div><h1>Genres</h1><p>{{ $genres->count() }} {{ \Illuminate\Support\Str::plural('genre', $genres->count()) }}. A genre can only be deleted when it has no games.</p></div>
        <a class="btn btn-primary" href="{{ url('/newgenre') }}"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg>Add genre</a>
    </div>

    @if ($genres->isEmpty())
        <div class="empty">
            <svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>
            <h2>No genres yet</h2>
            <p>Create a genre before adding games.</p>
            <a class="btn btn-primary" href="{{ url('/newgenre') }}">Add genre</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table responsive">
                <thead><tr><th>Genre</th><th class="num">Games</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
                <tbody>
                @foreach ($genres as $g)
                    <tr>
                        <td class="cell-main"><strong>{{ $g->name }}</strong></td>
                        <td data-label="Games" class="num"><a href="{{ url('/store').'?'.http_build_query(['by' => 'genre', 'search' => $g->name]) }}">{{ $g->games_count }}</a></td>
                        <td class="actions">
                            <div class="btn-row">
                                <a class="btn btn-sm" href="{{ url('/updategenreview/'.$g->id) }}"><svg class="icon" aria-hidden="true"><use href="#i-edit"/></svg>Edit</a>
                                <a class="btn btn-sm btn-danger" href="{{ url('/delete/'.$g->id) }}" data-confirm="Delete the genre “{{ $g->name }}”?"><svg class="icon" aria-hidden="true"><use href="#i-trash"/></svg>Delete</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
