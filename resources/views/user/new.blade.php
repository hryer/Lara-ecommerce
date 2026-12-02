@extends('layouts.admin')

@section('title', 'New user')

@section('admin')
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/manageuser') }}">Users</a><span aria-hidden="true">/</span><span aria-current="page">New</span></nav>
    <div class="page-head"><div><h1>New user</h1><p>New accounts start as members; promote them from the users list.</p></div></div>
    <div class="panel panel-medium">
        @include('user.form', ['action' => url('/insertUser'), 'submit' => 'Create user', 'u' => null, 'mode' => 'new'])
    </div>
@endsection
