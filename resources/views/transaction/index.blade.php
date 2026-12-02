@extends('layouts.admin')

@section('title', 'Transactions')

@section('admin')
    @php
        $revenue = $transactions->sum(fn ($t) => $t->games->sum(fn ($g) => $g->pivot->quantity * $g->price));
        $units = $transactions->sum(fn ($t) => $t->games->sum('pivot.quantity'));
    @endphp
    <div class="page-head">
        <div><h1>{{ $action ? ucfirst($action).' transactions' : 'Transactions' }}</h1><p>Every order placed in the store, newest first.</p></div>
    </div>

    <div class="stats">
        <div class="stat"><span>Orders</span><strong>{{ $transactions->count() }}</strong></div>
        <div class="stat"><span>Copies sold</span><strong>{{ $units }}</strong></div>
        <div class="stat"><span>Revenue</span><strong>@rupiah($revenue)</strong></div>
    </div>

    @if ($transactions->isEmpty())
        <div class="empty">
            <svg class="icon" aria-hidden="true"><use href="#i-receipt"/></svg>
            <h2>No transactions yet</h2>
            <p>Orders appear here as soon as a customer checks out.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table responsive">
                <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th class="num">Items</th><th class="num">Total</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
                <tbody>
                @foreach ($transactions as $transaction)
                    <tr>
                        <td class="cell-main"><strong>#{{ $transaction->id }}</strong></td>
                        <td data-label="Customer">{{ $transaction->user?->email ?? 'Deleted user' }}</td>
                        <td data-label="Date" class="nowrap">{{ $transaction->created_at?->format('j M Y, H:i') }}</td>
                        <td data-label="Items" class="num">{{ $transaction->games->sum('pivot.quantity') }}</td>
                        <td data-label="Total" class="num">@rupiah($transaction->games->sum(fn ($g) => $g->pivot->quantity * $g->price))</td>
                        <td class="actions">
                            <div class="btn-row">
                                <a class="btn btn-sm" href="{{ url('transaction/detail/'.$transaction->id) }}">Details</a>
                                <a class="btn btn-sm btn-danger" href="{{ url('transaction/delete/'.$transaction->id) }}" data-confirm="Delete order #{{ $transaction->id }}? The games leave the customer's library."><svg class="icon" aria-hidden="true"><use href="#i-trash"/></svg>Delete</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
