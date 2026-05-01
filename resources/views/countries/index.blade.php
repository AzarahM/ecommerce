@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Explore Countries 🌍</h1>
        <p class="text-muted">
            Choose a cultural store and discover products, stories, and traditions from around the world.
        </p>
    </div>

    <div class="row">
        @foreach($countries as $country)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 text-center">
                    <div class="card-body p-4">

                        @php
                            $flagCodes = [
                                'japan' => 'jp',
                                'korea' => 'kr',
                                'trinidad' => 'tt',
                                'france' => 'fr',
                                'italy' => 'it',
                                'india' => 'in',
                            ];

                            $flagCode = $flagCodes[$country->slug] ?? null;
                        @endphp

                        @if($flagCode)
                            <img
                                src="https://flagcdn.com/w160/{{ $flagCode }}.png"
                                alt="{{ $country->name }} flag"
                                style="width: 100px; height: 65px; object-fit: cover; border-radius: 8px; margin-bottom: 25px;"
                            >
                        @else
                            <div style="font-size: 60px; margin-bottom: 20px;">🌍</div>
                        @endif

                        <h3 class="fw-bold">{{ $country->name }}</h3>

                        <p class="text-muted">
                            {{ $country->description }}
                        </p>

                        <a href="{{ route('store.show', $country->id) }}" class="btn btn-dark w-100">
                            View {{ $country->name }} Store
                        </a>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
