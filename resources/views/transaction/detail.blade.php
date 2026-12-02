@extends('layouts.admin')

@section('title', 'Order #'.$transaction->id)

@section('admin')
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/transaction') }}">Transactions</a><span aria-hidden="true">/</span><span aria-current="page">#{{ $transaction->id }}</span></nav>
    <div class="page-head">
        <div>
            <h1>Order #{{ $transaction->id }}</h1>
            <p>{{ $transaction->user?->name ?? 'Deleted user' }} · {{ $transaction->user?->email }} · {{ $transaction->created_at?->format('j F Y, H:i') }}</p>
        </div>
        <a class="btn" href="{{ url('/transaction') }}"><svg class="icon" aria-hidden="true"><use href="#i-arrow-left"/></svg>All transactions</a>
    </div>

    <div class="table-wrap">
        <table class="table responsive">
            <thead><tr><th>Game</th><th class="num">Price</th><th class="num">Quantity</th><th class="num">Subtotal</th></tr></thead>
            <tbody>
            @forelse ($transaction->games as $game)
                <tr>
                    <td class="cell-main"><div class="cell-title"><img class="thumb" src="{{ asset($game->picture) }}" alt=""><strong>{{ $game->name }}</strong></div></td>
                    <td data-label="Price" class="num">@rupiah($game->price)</td>
                    <td data-label="Quantity" class="num">{{ $game->pivot->quantity }}</td>
                    <td data-label="Subtotal" class="num">@rupiah($game->pivot->quantity * $game->price)</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">The games of this order were deleted from the catalogue.</td></tr>
            @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="num" data-label="Total quantity" colspan="2">{{ $transaction->games->sum('pivot.quantity') }}</td>
                    <td class="num" data-label="Total price">@rupiah($transaction->games->sum(fn ($t) => $t->pivot->quantity * $t->price))</td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
