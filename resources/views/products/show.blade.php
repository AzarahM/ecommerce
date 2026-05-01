@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('store.index') }}" class="btn btn-outline-dark mb-4">
        ← Back to Store
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            @if($product->image)
                <img
                    src="{{ asset('template_default/images/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="img-fluid mb-4"
                    style="max-height: 420px; width: 100%; object-fit: cover; border-radius: 12px;"
                >
            @endif

            <span class="badge bg-dark mb-3">
                {{ $product->category }}
            </span>

            <h1 class="fw-bold">{{ $product->name }}</h1>

            <h3 class="text-success fw-bold mb-3">
                ${{ number_format($product->price, 2) }}
            </h3>

            <p class="lead">
                {{ $product->description }}
            </p>

            <hr>

            <h4 class="fw-bold">Cultural Story 🌍</h4>

            <p class="text-muted">
                {{ $product->cultural_story }}
            </p>

            <div class="mt-4">
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-dark">
                        Add to Cart
                    </button>
                </form>

                <form action="{{ route('wishlist.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-dark">
                        Add to Wishlist
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
