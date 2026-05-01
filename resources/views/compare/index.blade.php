@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="fw-bold">Product Comparison ⚖️</h1>
        <p class="text-muted">
            Compare saved wishlist products side-by-side before making a shopping decision.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(count($compare) > 0)
        <div class="mb-3">
            <form action="{{ route('compare.clear') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    Clear Comparison
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Feature</th>
                        @foreach($compare as $item)
                            <th>{{ $item['name'] }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <th>Image</th>
                        @foreach($compare as $item)
                            <td>
                                @if(!empty($item['image']))
                                    <img
                                        src="{{ asset('template_default/images/' . $item['image']) }}"
                                        alt="{{ $item['name'] }}"
                                        style="width: 150px; height: 110px; object-fit: cover; border-radius: 8px;"
                                    >
                                @else
                                    No image
                                @endif
                            </td>
                        @endforeach
                    </tr>

                    <tr>
                        <th>Country</th>
                        @foreach($compare as $item)
                            <td>{{ $item['country'] }}</td>
                        @endforeach
                    </tr>

                    <tr>
                        <th>Category</th>
                        @foreach($compare as $item)
                            <td>{{ $item['category'] }}</td>
                        @endforeach
                    </tr>

                    <tr>
                        <th>Price</th>
                        @foreach($compare as $item)
                            <td><strong>${{ number_format($item['price'], 2) }}</strong></td>
                        @endforeach
                    </tr>

                    <tr>
                        <th>Description</th>
                        @foreach($compare as $item)
                            <td>{{ $item['description'] }}</td>
                        @endforeach
                    </tr>

                    <tr>
                        <th>Cultural Story</th>
                        @foreach($compare as $item)
                            <td>{{ $item['cultural_story'] }}</td>
                        @endforeach
                    </tr>

                    <tr>
                        <th>Action</th>
                        @foreach($compare as $id => $item)
                            <td>
                                <form action="{{ route('compare.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        <a href="{{ route('wishlist.index') }}" class="btn btn-outline-dark">
            Back to Wishlist
        </a>
    @else
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-5">
                <h3>No products selected for comparison.</h3>
                <p class="text-muted">
                    Go to your wishlist and add products to compare them side-by-side.
                </p>

                <a href="{{ route('wishlist.index') }}" class="btn btn-dark">
                    Go to Wishlist
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
