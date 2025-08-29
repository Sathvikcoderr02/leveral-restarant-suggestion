@extends('layouts.app')

@section('content')
    <div class="search-box mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="text-center mb-4">Restaurants in {{ $city }}</h2>
                <a href="{{ route('restaurants.index') }}" class="btn btn-outline-secondary mb-3">
                    &larr; Back to Search
                </a>
            </div>
        </div>
    </div>

    @if($restaurants->isEmpty())
        <div class="alert alert-info">
            No restaurants found in {{ $city }}. Try another city.
        </div>
    @else
        <div class="row">
            @foreach($restaurants as $restaurant)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 restaurant-card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $restaurant['name'] }}</h5>
                            <p class="card-text text-muted">
                                <i class="bi bi-geo-alt"></i> {{ $restaurant['address'] }}
                            </p>
                            @if($restaurant['rating'] !== 'No rating')
                                <div class="rating">
                                    @php
                                        $fullStars = floor($restaurant['rating']);
                                        $hasHalfStar = $restaurant['rating'] - $fullStars >= 0.5;
                                    @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullStars)
                                            <i class="bi bi-star-fill"></i>
                                        @elseif($i == $fullStars + 1 && $hasHalfStar)
                                            <i class="bi bi-star-half"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                    <span class="ms-1">{{ number_format($restaurant['rating'], 1) }}/5</span>
                                </div>
                            @else
                                <div class="text-muted">No rating available</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('restaurants.index') }}" class="btn btn-outline-primary">
                Search Another City
            </a>
        </div>
    @endif
@endsection
