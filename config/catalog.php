<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Catalog config
    |--------------------------------------------------------------------------
    |
    | Switch providers here without touching application code.
    |
    */
    'providers' => [
        'main' => [
            'base_url' => env('CATALOG_PROVIDER_BASE_URL', 'https://dummyjson.com/products/category/smartphones'),
            'timeout' => (int) env('CATALOG_PROVIDER_TIMEOUT', 3),
        ],
    ],
];
