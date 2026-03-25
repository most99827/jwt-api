<?php

return [

    'paths' => [
        'api/*',
    ],

    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins
    |--------------------------------------------------------------------------
    | List every frontend origin that is allowed to send credentialed requests.
    | Wildcards ('*') cannot be used together with `supports_credentials = true`.
    |--------------------------------------------------------------------------
    */
    'allowed_origins' => [
        'http://localhost:3000',
        'http://localhost:5173',
        'http://localhost:5174',
        'http://localhost:5174',
        // Add your production frontend URL here when deploying, e.g.:
        // 'https://app.snackland.com',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [
        'Authorization',
    ],

    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Credentials
    |--------------------------------------------------------------------------
    | Must be true so the browser includes the HttpOnly cookie in
    | cross-origin requests (withCredentials: true on the frontend).
    |--------------------------------------------------------------------------
    */
    'supports_credentials' => true,
];

