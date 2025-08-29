<?php

/**
 * Vercel configuration for Laravel
 */

// Set the public path
$publicPath = __DIR__.'/public';

// Set the storage path
$storagePath = __DIR__.'/storage';

// Ensure storage directory exists
if (!file_exists($storagePath)) {
    mkdir($storagePath, 0755, true);
    mkdir($storagePath.'/framework/views', 0755, true);
    mkdir($storagePath.'/framework/cache', 0755, true);
    mkdir($storagePath.'/framework/sessions', 0755, true);
    mkdir($storagePath.'/logs', 0755, true);
}

// Set the environment file
if (!file_exists(__DIR__.'/.env') && file_exists(__DIR__.'/.env.vercel')) {
    copy(__DIR__.'/.env.vercel', __DIR__.'/.env');
}

// Return the configuration
return [
    'public' => $publicPath,
    'storage' => $storagePath,
];
