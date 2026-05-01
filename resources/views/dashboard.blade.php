@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="fw-bold">Culture Cart Dashboard 👤</h1>
        <p class="text-muted">
            Track your points, badges, and cultural shopping progress.
        </p>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div style="font-size: 48px;">🌍</div>

                    <h4 class="fw-bold mt-2">
                        {{ Auth::user()->name }}
                    </h4>

                    <p class="text-muted mb-0">
                        Culture Cart Member
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div style="font-size: 48px;">⭐</div>

                    <h4 class="fw-bold mt-2">Points</h4>

                    <p style="font-size: 38px; font-weight: bold; color: #f96d00;">
                        {{ $points }}
                    </p>

                    <p class="text-muted">
                        Earn 10 points whenever you add a cultural product to your cart.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div style="font-size: 48px;">🏆</div>

                    <h4 class="fw-bold mt-2">Badge Count</h4>

                    <p style="font-size: 38px; font-weight: bold;">
                        {{ count($badges) }}
                    </p>

                    <p class="text-muted">
                        Badges unlock as your points increase.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h3 class="fw-bold mb-3">Your Badges 🏅</h3>

            @if(count($badges) > 0)
                <div class="row">
                    @foreach($badges as $badge)
                        <div class="col-md-4 mb-3">
                            <div class="alert alert-warning text-center h-100">
                                <div style="font-size: 32px;">🏆</div>
                                <strong>{{ $badge }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    No badges yet. Add products to your cart to start earning rewards.
                </div>
            @endif
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h3 class="fw-bold mb-3">Quick Actions</h3>

            <a href="{{ route('store.index') }}" class="btn btn-dark mb-2">
                Browse Store
            </a>

            <a href="{{ route('countries.index') }}" class="btn btn-outline-dark mb-2">
                Explore Countries
            </a>

            <a href="{{ route('cart.index') }}" class="btn btn-outline-dark mb-2">
                View Cart
            </a>

            <a href="{{ route('wishlist.index') }}" class="btn btn-outline-dark mb-2">
                View Wishlist
            </a>
        </div>
    </div>
</div>
@endsection
