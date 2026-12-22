<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter([
        'https://metrostarcare-portal.vercel.app',
        'https://metrostarcare-portal-git-dev-mostechllps-projects.vercel.app',
        env('FRONTEND_URL'),
        'http://localhost:5173',
        'http://localhost:5174',
    ])),

    'allowed_origins_patterns' => [
        '#^https://metrostarcare-portal(-[a-z0-9-]+)?\.vercel\.app$#i',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => ['Content-Disposition'],

    'max_age' => 0,

    'supports_credentials' => false,

];
