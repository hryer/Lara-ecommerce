@extends('layouts.admin')

@section('title', 'Edit '.$genre->name)

@section('admin')
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/managegenre') }}">Genres</a><span aria-hidden="true">/</span><span aria-current="page">{{ $genre->name }}</span></nav>
    <div class="page-head"><div><h1>Edit genre</h1><p>{{ $genre->name }}</p></div></div>
    <div class="panel panel-narrow" style="margin: 0">
        @include('genre.form', ['action' => url('/updategenre/'.$genre->id), 'submit' => 'Save changes'])
    </div>
@endsection
