@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Culture Cart Store 🛍️</h1>
            <p class="text-muted">Browse, search and filter cultural products from around the world.</p>
        </div>

        <a href="{{ route('countries.index') }}" class="btn btn-outline-dark">
            Browse by Country
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('store.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Search Product</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search kimono, skincare, steelpan..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sort By</label>
                    <select name="sort" class="form-control">
                        <option value="">Newest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                            Price: Low to High
                        </option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                            Price: High to Low
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark w-100">Apply</button>
                </div>
            </form>

            <div class="mt-3">
                <a href="{{ route('store.index') }}" class="btn btn-outline-secondary btn-sm">
                    Reset Filters
                </a>
            </div>
        </div>
    </div>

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
                    No products found. Try another search or reset the filters.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
