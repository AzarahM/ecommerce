@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="fw-bold">Your Wishlist ❤️</h1>
        <p class="text-muted">
            Save products for later and add selected items to comparison.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(count($wishlist) > 0)
        <div class="row">
            @foreach($wishlist as $id => $item)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">

                        @if(!empty($item['image']))
                            <img
                                src="{{ asset('template_default/images/' . $item['image']) }}"
                                alt="{{ $item['name'] }}"
                                class="card-img-top"
                                style="height: 220px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h3 class="fw-bold">{{ $item['name'] }}</h3>

                            <h5 class="text-success fw-bold">
                                ${{ number_format($item['price'], 2) }}
                            </h5>

                            <p class="text-muted">
                                {{ $item['description'] ?? 'Saved cultural product.' }}
                            </p>

                            <div class="mt-auto">
                                <form action="{{ route('compare.add', $id) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-primary w-100">
                                        Add to Compare
                                    </button>
                                </form>

                                <form action="{{ route('wishlist.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        Remove from Wishlist
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <a href="{{ route('compare.index') }}" class="btn btn-dark">
            View Product Comparison
        </a>

        <a href="{{ route('store.index') }}" class="btn btn-outline-dark">
            Continue Shopping
        </a>
    @else
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-5">
                <h3>Your wishlist is empty.</h3>
                <p class="text-muted">
                    Save cultural products here so you can revisit and compare them later.
                </p>

                <a href="{{ route('store.index') }}" class="btn btn-dark">
                    Browse Products
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
