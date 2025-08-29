<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RestaurantController extends Controller
{
    /**
     * Show the search form
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('restaurants.index');
    }

    /**
     * Search for restaurants in the specified city
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function search(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:255',
        ]);

        $city = $request->input('city');
        $apiKey = config('google.maps.api_key');
        
        if (empty($apiKey)) {
            return back()->with('error', 'Google Maps API key is not configured.');
        }

        // Debug: Log the API key being used (first 5 characters for security)
        \Log::info('Using API key: ' . substr($apiKey, 0, 5) . '...');

        try {
            // First, get the coordinates for the city
            $geocodeResponse = Http::get('https://maps.googleapis.com/maps/api/geocode/json', [
                'address' => $city,
                'key' => $apiKey,
            ]);

            $geocodeData = $geocodeResponse->json();

            // Debug: Log the API response
            \Log::info('Geocode API Response:', [
                'status' => $geocodeData['status'] ?? 'NO_STATUS',
                'results_count' => isset($geocodeData['results']) ? count($geocodeData['results']) : 0,
                'error_message' => $geocodeData['error_message'] ?? 'No error message',
            ]);

            if ($geocodeData['status'] !== 'OK' || empty($geocodeData['results'])) {
                return back()->with('error', 'Could not find the specified city. ' . 
                    ($geocodeData['error_message'] ?? 'Please try again.'));
            }

            $location = $geocodeData['results'][0]['geometry']['location'];
            $lat = $location['lat'];
            $lng = $location['lng'];

            // Now search for restaurants near the coordinates
            $placesResponse = Http::get('https://maps.googleapis.com/maps/api/place/nearbysearch/json', [
                'location' => "$lat,$lng",
                'radius' => 5000, // 5km radius
                'type' => 'restaurant',
                'key' => $apiKey,
            ]);

            $placesData = $placesResponse->json();

            if ($placesData['status'] !== 'OK') {
                return back()->with('error', 'Could not find any restaurants in the specified city.');
            }

            $restaurants = collect($placesData['results'])
                ->take(10) // Limit to 10 restaurants
                ->map(function ($place) use ($apiKey) {
                    // Get more details for each place to get the full address
                    $detailsResponse = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
                        'place_id' => $place['place_id'],
                        'fields' => 'formatted_address',
                        'key' => $apiKey,
                    ]);

                    $details = $detailsResponse->json();
                    
                    return [
                        'name' => $place['name'] ?? 'N/A',
                        'address' => $details['result']['formatted_address'] ?? ($place['vicinity'] ?? 'Address not available'),
                        'rating' => $place['rating'] ?? 'No rating',
                    ];
                });

            return view('restaurants.results', [
                'restaurants' => $restaurants,
                'city' => $city,
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching restaurant data: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while fetching restaurant data.');
        }
    }
}
