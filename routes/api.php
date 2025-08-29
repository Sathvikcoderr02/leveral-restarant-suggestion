<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Config;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/test-api-key', function () {
    return response()->json([
        'api_key_configured' => !empty(config('google.maps.api_key')),
        'api_key_starts_with' => substr(config('google.maps.api_key', ''), 0, 5) . '...',
        'env_file_exists' => file_exists(base_path('.env')),
        'config_cached' => file_exists(base_path('bootstrap/cache/config.php')),
    ]);
});
