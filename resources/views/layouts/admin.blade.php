{{-- Admin pages: the store shell plus a section sidebar. Pages fill @section('admin'). --}}
@extends('layouts.app')

@php
    $here = fn (...$p) => request()->is(...$p) ? 'aria-current=page' : '';
@endphp

@section('content')
<div class="admin-shell">
    <aside class="admin-side" aria-label="Admin sections">
        <h2>Admin</h2>
        <nav>
            <a href="{{ url('/managegame') }}" {{ $here('managegame', 'newgame', 'updategameview/*') }}><svg class="icon" aria-hidden="true"><use href="#i-gamepad"/></svg>Games</a>
            <a href="{{ url('/managegenre') }}" {{ $here('managegenre', 'newgenre', 'updategenreview/*') }}><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Genres</a>
            <a href="{{ url('/manageuser') }}" {{ $here('manageuser', 'newuser', 'editUser/*') }}><svg class="icon" aria-hidden="true"><use href="#i-users"/></svg>Users</a>
            <a href="{{ url('/transaction') }}" {{ $here('transaction', 'transaction/*') }}><svg class="icon" aria-hidden="true"><use href="#i-receipt"/></svg>Transactions</a>
            <a href="{{ url('/store') }}"><svg class="icon" aria-hidden="true"><use href="#i-bag"/></svg>View store</a>
        </nav>
    </aside>
    <div class="admin-main">
        @yield('admin')
    </div>
</div>
@endsection
