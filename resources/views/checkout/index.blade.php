@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="fw-bold">Checkout 🧾</h1>
        <p class="text-muted">
            Complete your order using the mock checkout or Stripe test payment.
        </p>
    </div>

    @php $total = 0; @endphp

    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h3 class="fw-bold mb-3">Customer Details</h3>

                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input
                                type="text"
                                name="full_name"
                                class="form-control"
                                value="{{ old('full_name') }}"
                            >

                            @error('full_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                            >

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Delivery Address</label>
                            <textarea
                                name="address"
                                class="form-control"
                                rows="4"
                            >{{ old('address') }}</textarea>

                            @error('address')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-control">
                                <option value="">Choose payment method</option>
                                <option value="Cash on Delivery">Cash on Delivery</option>
                                <option value="Mock Card Payment">Mock Card Payment</option>
                            </select>

                            @error('payment_method')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-dark w-100">
                            Place Mock Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h3 class="fw-bold mb-3">Order Summary</h3>

                    @foreach($cart as $item)
                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            <strong>${{ number_format($subtotal, 2) }}</strong>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between">
                        <h5>Total</h5>
                        <h5>${{ number_format($total, 2) }}</h5>
                    </div>

                    <p class="text-muted mt-3 small">
                        You can place a mock order or test Stripe Checkout using Stripe test mode.
                    </p>

                    <a href="{{ route('stripe.checkout') }}" class="btn btn-primary w-100 mt-2">
                        Pay with Stripe
                    </a>

                    <a href="{{ route('cart.index') }}" class="btn btn-outline-dark w-100 mt-2">
                        Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
