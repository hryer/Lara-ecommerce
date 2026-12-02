<form class="form" method="POST" action="{{ $action }}">
    {{ csrf_field() }}
    <div class="field {{ $errors->has('name') ? 'has-error' : '' }}">
        <label for="name">Genre name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $genre?->name) }}" placeholder="e.g. Racing" required minlength="3" maxlength="255" autofocus @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @include('partials.field-error', ['name' => 'name'])
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $submit }}</button>
        <a class="btn btn-ghost" href="{{ url('/managegenre') }}">Cancel</a>
    </div>
</form>
