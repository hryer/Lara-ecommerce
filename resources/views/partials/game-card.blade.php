{{-- One game in a grid. $g = Game; optional $sub = extra line (e.g. "Bought 2 Dec 2026"). --}}
<article class="game-card">
    <div class="cover">
        <img src="{{ asset($g->picture) }}" alt="Cover art for {{ $g->name }}" loading="lazy" width="480" height="270">
    </div>
    <div class="body">
        @if ($g->genre)<span class="tag">{{ $g->genre->name }}</span>@endif
        <h3><a href="{{ url('detail/'.$g->id) }}">{{ $g->name }}</a></h3>
        @isset($sub)<span class="sub">{{ $sub }}</span>@endisset
        <div class="meta">
            @isset($owned)
                <span class="owned"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>In your library</span>
            @else
                <span class="price">@rupiah($g->price)</span>
                <span class="cta" aria-hidden="true">@auth Buy @else View @endauth<svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg></span>
            @endisset
        </div>
    </div>
</article>
