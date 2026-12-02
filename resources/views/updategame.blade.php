@extends('layouts.admin')

@section('title', 'Edit '.$game->name)

@section('admin')
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/managegame') }}">Games</a><span aria-hidden="true">/</span><span aria-current="page">{{ $game->name }}</span></nav>
    <div class="page-head">
        <div><h1>Edit game</h1><p>{{ $game->name }}</p></div>
        <a class="btn" href="{{ url('detail/'.$game->id) }}">View in store <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>
    <div class="panel panel-medium">
        @include('game.form', ['action' => url('/updategame'), 'submit' => 'Save changes'])
    </div>
@endsection
