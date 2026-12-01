@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-default">
                    <div class="panel-heading">Your Cart</div>
                    <div class="panel-body">
                        <table class="table text-capitalize">
                            <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Sub-Total</th>
                                <th></th>
                            </tr>
                            </thead>

                            @php
                                $totalQty = 0;
                                $totalPrice = 0;
                            @endphp
                            @for($i = 0 ; $i < count($cart) ; $i++)
                                <tr>
                                    <td><img src="{{ asset($cart[$i]['game']->picture) }}" width="100px"></td>
                                    <td>{{ $cart[$i]['game']->name }}</td>
                                    <td>{{ $cart[$i]['quantity'] }}</td>
                                    <td>{{ $cart[$i]['game']->price }}</td>
                                    <td>{{ $cart[$i]['game']->price * $cart[$i]['quantity'] }}</td>
                                    <td>
                                        <form action="{{ url('/cart/'.$cart[$i]['game']->id) }}" method="POST">
                                            {{ csrf_field() }}
                                            {{ method_field('DELETE') }}
                                            <button class="btn btn-danger">Delete</button>
                                        </form>
                                    </td>

                                    @php
                                        $totalQty += $cart[$i]['quantity'];
                                        $totalPrice += $cart[$i]['game']->price * $cart[$i]['quantity'];
                                    @endphp
                                </tr>
                            @endfor
                        </table>

                        <div class="lead text-center">
                            Total Quantity : {{ $totalQty }}
                        </div>
                        <div class="lead text-center">
                            Total Price : {{ $totalPrice }}
                        </div>
                        @if(count($cart) > 0)
                        <div class="text-center">
                            <form action="{{ url('/transaction') }}" method="POST">
                                {{ csrf_field() }}
                                <button class="btn btn-lg btn-primary">Check Out</button>
                            </form>
                        </div>
                        @else
                        <div class="text-center">
                            Your cart is empty. <a href="{{ url('/store') }}">Browse the store</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
