@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <a href="{{ route('countries.index') }}" class="btn btn-outline-dark mb-3">
            ← Back to Countries
        </a>

        <h1 class="fw-bold">{{ $country->name }} Store 🛍️</h1>
        <p class="text-muted">{{ $country->description }}</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">

                    @if($product->image)
                        <img
                            src="{{ asset('template_default/images/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="card-img-top"
                            style="height: 230px; object-fit: cover;"
                        >
                    @endif

                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-dark mb-2" style="width: fit-content;">
                            {{ $product->category }}
                        </span>

                        <h3 class="card-title">{{ $product->name }}</h3>

                        <h5 class="text-success fw-bold">
                            ${{ number_format($product->price, 2) }}
                        </h5>

                        <p class="card-text">
                            {{ $product->description }}
                        </p>

                        <p class="text-muted small">
                            {{ $product->cultural_story }}
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-secondary w-100 mb-2">
                                View Details
                            </a>

                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-2">
                                @csrf
                                <button type="submit" class="btn btn-dark w-100">
                                    Add to Cart
                                </button>
                            </form>

                            <form action="{{ route('wishlist.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-dark w-100">
                                    Add to Wishlist
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No products found for this country yet.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
