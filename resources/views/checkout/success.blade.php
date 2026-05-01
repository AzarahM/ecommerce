@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-body text-center p-5">
            <div style="font-size: 60px;">✅</div>

            <h1 class="fw-bold">Order Placed Successfully!</h1>

            <p class="text-muted">
                Thank you, {{ $order['full_name'] }}. Your Culture Cart mock order has been received.
            </p>

            <h3 class="mt-4">
                Total Paid: ${{ number_format($order['total'], 2) }}
            </h3>

            <p class="mt-3">
                Payment Method: <strong>{{ $order['payment_method'] }}</strong>
            </p>

            <p>
                Delivery Address: <strong>{{ $order['address'] }}</strong>
            </p>

            <hr>

            <h4 class="fw-bold">Items Ordered</h4>

            <div class="mt-3">
                @foreach($order['items'] as $item)
                    <p>
                        {{ $item['name'] }} x {{ $item['quantity'] }}
                        — ${{ number_format($item['price'] * $item['quantity'], 2) }}
                    </p>
                @endforeach
            </div>

            <a href="{{ route('store.index') }}" class="btn btn-dark mt-4">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection
