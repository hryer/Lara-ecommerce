@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <section class="profile-hero">
        <img class="avatar avatar-lg" src="{{ asset($user->pp) }}" alt="Profile picture of {{ $user->name }}" width="112" height="112">
        <div>
            <span class="tag tag-accent">{{ ucfirst($user->role) }}</span>
            <h1 style="margin-top: var(--s-2)">{{ $user->name }}</h1>
            <p>{{ $user->email }}</p>
        </div>
    </section>

    <div class="panel panel-medium">
        <h2>Edit profile</h2>
        <p class="muted">Your email address and password can only be changed by an admin.</p>
        <form enctype="multipart/form-data" class="form" method="POST" action="{{ url('/editprofile') }}">
            {{ csrf_field() }}
            <div class="form-grid cols-2">
                <div class="field {{ $errors->has('name') ? 'has-error' : '' }}">
                    <label for="name">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required minlength="5" maxlength="255" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @include('partials.field-error', ['name' => 'name'])
                </div>
                <div class="field {{ $errors->has('dob') ? 'has-error' : '' }}">
                    <label for="dob">Date of birth</label>
                    <input id="dob" type="date" name="dob" value="{{ old('dob', $user->dob) }}" autocomplete="bday" required @error('dob') aria-invalid="true" aria-describedby="dob-error" @enderror>
                    @include('partials.field-error', ['name' => 'dob'])
                </div>
            </div>
            <div class="field {{ $errors->has('pp') ? 'has-error' : '' }}">
                <label for="pp">Profile picture</label>
                <div class="current-pic"><img class="round" src="{{ asset($user->pp) }}" alt="">Current picture</div>
                <input id="pp" type="file" name="pp" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="pp-hint">
                <span class="hint" id="pp-hint">Optional. JPG, PNG, GIF or WebP up to 4 MB; leave empty to keep the current picture.</span>
                @include('partials.field-error', ['name' => 'pp'])
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save profile</button>
            </div>
        </form>
    </div>
@endsection
