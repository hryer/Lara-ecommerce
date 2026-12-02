@extends('layouts.app')

@section('title', 'Log in')

@section('content')
<div class="auth">
    <div class="auth-art">
        <img src="{{ asset('games/hutan.jpg') }}" alt="" width="1280" height="853">
        <span class="eyebrow">Welcome back</span>
        <h2>Pick up where you left off.</h2>
        <p>Your cart, your library and every game you own, one log-in away.</p>
    </div>
    <div class="auth-form">
        <h1>Log in</h1>
        <p class="lede">New here? <a href="{{ url('/register') }}">Create an account</a></p>

        <div class="demo-box" id="demo-login">
            <p><strong>Demo</strong> &mdash; this is a public demo, use one of these accounts (data is reset every night):</p>
            <div class="demo-accounts">
                <div class="demo-account">
                    <b>Admin</b>
                    <code>admin@gmail.com<br>admin123</code>
                    <button type="button" class="btn btn-sm demo-fill" data-email="admin@gmail.com" data-password="admin123">Use admin</button>
                </div>
                <div class="demo-account">
                    <b>Member</b>
                    <code>member@gmail.com<br>member123</code>
                    <button type="button" class="btn btn-sm demo-fill" data-email="member@gmail.com" data-password="member123">Use member</button>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg><div>{{ $errors->first() }}</div></div>
        @endif

        <form class="form" method="POST" action="{{ url('/login') }}">
            {{ csrf_field() }}
            <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus @error('email') aria-invalid="true" @enderror>
            </div>
            <div class="field {{ $errors->has('password') ? 'has-error' : '' }}">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required @error('password') aria-invalid="true" @enderror>
            </div>
            <label class="check"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember me</label>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Log in</button>
        </form>
    </div>
</div>
@endsection
