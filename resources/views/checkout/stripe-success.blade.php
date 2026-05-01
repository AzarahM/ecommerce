@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-body text-center p-5">
            <div style="font-size: 60px;">✅</div>

            <h1 class="fw-bold">Stripe Payment Successful!</h1>

            <p class="text-muted">
                Thank you. Your Culture Cart test payment was completed through Stripe Checkout.
            </p>

            <a href="{{ route('store.index') }}" class="btn btn-dark mt-4">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection
