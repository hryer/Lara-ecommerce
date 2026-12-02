@extends('layouts.app')

@section('title', 'Create account')

@section('content')
<div class="auth">
    <div class="auth-art">
        <img src="{{ asset('games/galaxy-tumblr-backgroundwallpapers-tumblr-galaxy-ajilbab-com-portal-1280x800-2yip0fop.jpg') }}" alt="" width="1280" height="800">
        <span class="eyebrow">Join Orizin</span>
        <h2>Start your library today.</h2>
        <p>Create a free account to buy games and keep them in one place.</p>
    </div>
    <div class="auth-form">
        <h1>Create account</h1>
        <p class="lede">Already have one? <a href="{{ url('/login') }}">Log in</a></p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg><div>Please fix the {{ $errors->count() }} highlighted {{ \Illuminate\Support\Str::plural('field', $errors->count()) }} below.</div></div>
        @endif

        @include('user.form', ['action' => url('/register'), 'submit' => 'Create account', 'u' => null, 'mode' => 'register'])
    </div>
</div>
@endsection
