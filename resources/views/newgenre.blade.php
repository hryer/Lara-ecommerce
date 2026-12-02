@extends('layouts.admin')

@section('title', 'New genre')

@section('admin')
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/managegenre') }}">Genres</a><span aria-hidden="true">/</span><span aria-current="page">New</span></nav>
    <div class="page-head"><div><h1>New genre</h1><p>Genres group games in the store filters.</p></div></div>
    <div class="panel panel-narrow" style="margin: 0">
        @include('genre.form', ['genre' => null, 'action' => url('/insertgenre'), 'submit' => 'Add genre'])
    </div>
@endsection
