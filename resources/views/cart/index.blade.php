@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="fw-bold">Your Cart 🛒</h1>
        <p class="text-muted">Review your selected cultural products before checkout.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(count($cart) > 0)
        @php $total = 0; @endphp

        <div class="row">
            <div class="col-md-8">
                @foreach($cart as $id => $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp

                    <div class="card mb-3 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h4 class="fw-bold">{{ $item['name'] }}</h4>
                                    <p class="mb-1 text-muted">Quantity: {{ $item['quantity'] }}</p>
                                    <p class="mb-1">Price: <strong>${{ number_format($item['price'], 2) }}</strong></p>
                                    <p class="mb-0">Subtotal: <strong>${{ number_format($subtotal, 2) }}</strong></p>
                                </div>

                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h3 class="fw-bold">Order Summary</h3>
                        <hr>

                        <div class="d-flex justify-content-between">
                            <span>Total</span>
                            <strong>${{ number_format($total, 2) }}</strong>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-dark w-100 mt-4">
                           Proceed to Checkout
                        </a>

                        <form action="{{ route('cart.clear') }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100">
                                Clear Cart
                            </button>
                        </form>

                        <a href="{{ route('store.index') }}" class="btn btn-outline-dark w-100 mt-2">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-5">
                <h3>Your cart is empty</h3>
                <p class="text-muted">Start exploring cultural products and add them to your cart.</p>
                <a href="{{ route('store.index') }}" class="btn btn-dark">
                    Browse Store
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
