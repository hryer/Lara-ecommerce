{{--
  Account form shared by registration, admin "new user" and admin "edit user".
  $action (url), $submit (button label), $mode: register|new|edit, $u: User being edited or null.
--}}
@php $editing = $mode === 'edit'; @endphp
<form enctype="multipart/form-data" class="form" method="POST" action="{{ $action }}">
    {{ csrf_field() }}

    <div class="field {{ $errors->has('name') ? 'has-error' : '' }}">
        <label for="name">Full name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $u?->name) }}" autocomplete="{{ $editing ? 'off' : 'name' }}" required minlength="5" maxlength="255" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @include('partials.field-error', ['name' => 'name'])
    </div>

    <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $u?->email) }}" placeholder="name@example.com" autocomplete="{{ $editing ? 'off' : 'email' }}" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @include('partials.field-error', ['name' => 'email'])
    </div>

    <div class="form-grid cols-2">
        <div class="field {{ $errors->has('password') ? 'has-error' : '' }}">
            <label for="password">{{ $editing ? 'New password' : 'Password' }}</label>
            <input id="password" type="password" name="password" autocomplete="new-password" aria-describedby="password-hint" @unless($editing) required @endunless @error('password') aria-invalid="true" @enderror>
            <span class="hint" id="password-hint">{{ $editing ? 'Leave empty to keep the current password. ' : '' }}At least 5 letters or digits.</span>
            @include('partials.field-error', ['name' => 'password'])
        </div>
        <div class="field">
            <label for="password-confirm">Confirm password</label>
            <input id="password-confirm" type="password" name="password_confirmation" autocomplete="new-password" @unless($editing) required @endunless>
        </div>
    </div>

    <div class="form-grid cols-2">
        <div class="field {{ $errors->has('dob') ? 'has-error' : '' }}">
            <label for="dob">Date of birth</label>
            <input id="dob" type="date" name="dob" value="{{ old('dob', $u?->dob) }}" autocomplete="{{ $editing ? 'off' : 'bday' }}" required aria-describedby="dob-hint" @error('dob') aria-invalid="true" @enderror>
            <span class="hint" id="dob-hint">You must be at least 12 years old.</span>
            @include('partials.field-error', ['name' => 'dob'])
        </div>
        @if ($editing)
            <div class="field {{ $errors->has('role') ? 'has-error' : '' }}">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="member" {{ old('role', $u->role) === 'member' ? 'selected' : '' }}>Member</option>
                    <option value="admin" {{ old('role', $u->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @include('partials.field-error', ['name' => 'role'])
            </div>
        @endif
    </div>

    <div class="field {{ $errors->has('pp') ? 'has-error' : '' }}">
        <label for="pp">Profile picture</label>
        @if ($editing)
            <div class="current-pic"><img class="round" src="{{ asset($u->pp) }}" alt="">Current picture</div>
        @endif
        <input id="pp" type="file" name="pp" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="pp-hint" @unless($editing) required @endunless>
        <span class="hint" id="pp-hint">JPG, PNG, GIF or WebP up to 4 MB.{{ $editing ? ' Leave empty to keep the current picture.' : '' }}</span>
        @include('partials.field-error', ['name' => 'pp'])
    </div>

    @if ($editing)
        <input type="hidden" name="id_update" value="{{ $u->id }}">
    @else
        <input type="hidden" name="role" value="member">
    @endif

    <div class="form-actions">
        <button type="submit" class="btn btn-primary {{ $mode === 'register' ? 'btn-lg btn-block' : '' }}">{{ $submit }}</button>
        @if ($mode !== 'register')
            <a class="btn btn-ghost" href="{{ url('/manageuser') }}">Cancel</a>
        @endif
    </div>
</form>
