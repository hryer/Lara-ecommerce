@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    @php
        $totalQty = 0;
        $totalPrice = 0;
        foreach ($cart as $line) {
            $totalQty += $line['quantity'];
            $totalPrice += $line['game']->price * $line['quantity'];
        }
    @endphp

    <div class="page-head">
        <div>
            <span class="eyebrow">Checkout</span>
            <h1>Your cart</h1>
            @if (count($cart) > 0)<p>{{ $totalQty }} {{ \Illuminate\Support\Str::plural('item', $totalQty) }} ready for checkout.</p>@endif
        </div>
    </div>

    @if (count($cart) === 0)
        <div class="empty">
            <svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg>
            <h2>Your cart is empty</h2>
            <p>Find something to play: the store has horror, adventure, RPGs and more.</p>
            <a class="btn btn-primary" href="{{ url('/store') }}">Browse the store</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="cart-lines">
                @foreach ($cart as $line)
                    @php $g = $line['game']; @endphp
                    <article class="cart-line">
                        <img src="{{ asset($g->picture) }}" alt="Cover art for {{ $g->name }}" width="136" height="77">
                        <div>
                            <h2><a href="{{ url('detail/'.$g->id) }}">{{ $g->name }}</a></h2>
                            <p class="sub mb-0">@rupiah($g->price) × {{ $line['quantity'] }}</p>
                        </div>
                        <div class="end">
                            <strong class="price">@rupiah($g->price * $line['quantity'])</strong>
                            <form action="{{ url('/cart/'.$g->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}
                                <button class="btn btn-ghost btn-sm" type="submit" aria-label="Remove {{ $g->name }} from cart">
                                    <svg class="icon" aria-hidden="true"><use href="#i-trash"/></svg> Remove
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="summary panel" aria-labelledby="summary-title">
                <h2 id="summary-title">Order summary</h2>
                <dl>
                    <dt>Total quantity</dt><dd>{{ $totalQty }}</dd>
                    <dt>Subtotal</dt><dd>@rupiah($totalPrice)</dd>
                    <dt>Fees</dt><dd>Rp 0</dd>
                    <dt class="total">Total price</dt><dd class="total">@rupiah($totalPrice)</dd>
                </dl>
                <form action="{{ url('/transaction') }}" method="POST">
                    {{ csrf_field() }}
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Check out</button>
                </form>
                <p class="hint" style="margin: var(--s-3) 0 0; text-align: center">Demo store: no payment is taken.</p>
            </aside>
        </div>
    @endif
@endsection
