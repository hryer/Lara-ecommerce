@extends('layouts.admin')

@section('title', 'Edit '.$user->name)

@section('admin')
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/manageuser') }}">Users</a><span aria-hidden="true">/</span><span aria-current="page">{{ $user->name }}</span></nav>
    <div class="page-head"><div><h1>Edit user</h1><p>{{ $user->email }}</p></div></div>
    @if (in_array(strtolower($user->email), \App\Http\Controllers\Controller::DEMO_EMAILS, true))
        <div class="alert alert-info"><svg class="icon" aria-hidden="true"><use href="#i-info"/></svg><div>This is a public demo account: its email, password and role stay fixed so every visitor can log in.</div></div>
    @endif
    <div class="panel panel-medium">
        @include('user.form', ['action' => url('/updateUser'), 'submit' => 'Save changes', 'u' => $user, 'mode' => 'edit'])
    </div>
@endsection
