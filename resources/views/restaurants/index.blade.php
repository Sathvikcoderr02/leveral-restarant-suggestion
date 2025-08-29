@extends('layouts.app')

@section('content')
    <div class="search-box">
        <div class="row justify-content-center">
            <div class="col-md-8">
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <h2 class="text-center mb-4">Find Restaurants</h2>
                
                <form action="{{ route('restaurants.search') }}" method="POST">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="text" 
                               name="city" 
                               class="form-control form-control-lg" 
                               placeholder="Enter a city name (e.g., New York, London, Tokyo)" 
                               required
                               value="{{ old('city') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <p class="text-muted">
                        <small>Search for restaurants in any city around the world</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <h3>How it works</h3>
        <div class="row mt-4">
            <div class="col-md-4 mb-4">
                <div class="p-3">
                    <div class="mb-3">
                        <span class="display-4">🔍</span>
                    </div>
                    <h4>1. Search</h4>
                    <p>Enter the name of a city to find restaurants in that area.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-3">
                    <div class="mb-3">
                        <span class="display-4">🍽️</span>
                    </div>
                    <h4>2. Explore</h4>
                    <p>Browse through the list of top-rated restaurants.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-3">
                    <div class="mb-3">
                        <span class="display-4">📍</span>
                    </div>
                    <h4>3. Visit</h4>
                    <p>Get the address and rating for each restaurant.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
