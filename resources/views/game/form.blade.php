{{-- Game form shared by "new game" and "edit game". $game = Game or null, $genres, $action, $submit. --}}
<form enctype="multipart/form-data" class="form" method="POST" action="{{ $action }}">
    {{ csrf_field() }}

    <div class="field {{ $errors->has('name') ? 'has-error' : '' }}">
        <label for="name">Game name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $game?->name) }}" placeholder="e.g. Neon Drift" required minlength="3" maxlength="255" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @include('partials.field-error', ['name' => 'name'])
    </div>

    <div class="form-grid cols-2">
        <div class="field {{ $errors->has('price') ? 'has-error' : '' }}">
            <label for="price">Price</label>
            <div class="input-prefix">
                <span aria-hidden="true">Rp</span>
                <input id="price" type="number" name="price" value="{{ old('price', $game?->price) }}" min="1" step="1" inputmode="numeric" placeholder="149000" required aria-describedby="price-hint" @error('price') aria-invalid="true" @enderror>
            </div>
            <span class="hint" id="price-hint">Whole rupiah, no dots.</span>
            @include('partials.field-error', ['name' => 'price'])
        </div>
        <div class="field {{ $errors->has('rdate') ? 'has-error' : '' }}">
            <label for="rdate">Release date</label>
            <input id="rdate" type="date" name="rdate" value="{{ old('rdate', $game?->rdate) }}" required @error('rdate') aria-invalid="true" aria-describedby="rdate-error" @enderror>
            @include('partials.field-error', ['name' => 'rdate'])
        </div>
    </div>

    <div class="field {{ $errors->has('genre') ? 'has-error' : '' }}">
        <label for="genre">Genre</label>
        <select name="genre" id="genre" required @error('genre') aria-invalid="true" aria-describedby="genre-error" @enderror>
            @foreach ($genres as $genre)
                <option value="{{ $genre->id }}" {{ (string) old('genre', $game?->genre_id) === (string) $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
            @endforeach
        </select>
        @include('partials.field-error', ['name' => 'genre'])
    </div>

    <div class="field {{ $errors->has('picture') ? 'has-error' : '' }}">
        <label for="picture">Cover picture</label>
        @if ($game)
            <div class="current-pic"><img src="{{ asset($game->picture) }}" alt="">Current cover</div>
        @endif
        <input id="picture" type="file" name="picture" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="picture-hint" @unless($game) required @endunless>
        <span class="hint" id="picture-hint">JPG, PNG, GIF or WebP up to 4 MB; a 16:9 picture looks best.{{ $game ? ' Leave empty to keep the current picture.' : '' }}</span>
        @include('partials.field-error', ['name' => 'picture'])
    </div>

    @if ($game)
        <input type="hidden" name="update_id" value="{{ $game->id }}">
    @endif

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $submit }}</button>
        <a class="btn btn-ghost" href="{{ url('/managegame') }}">Cancel</a>
    </div>
</form>
