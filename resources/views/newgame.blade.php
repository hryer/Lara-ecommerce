@extends('layouts.admin')

@section('title', 'New game')

@section('admin')
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/managegame') }}">Games</a><span aria-hidden="true">/</span><span aria-current="page">New</span></nav>
    <div class="page-head"><div><h1>New game</h1><p>Add a game to the store catalogue.</p></div></div>
    <div class="panel panel-medium">
        @include('game.form', ['game' => null, 'action' => url('/insertgame'), 'submit' => 'Add game'])
    </div>
@endsection
