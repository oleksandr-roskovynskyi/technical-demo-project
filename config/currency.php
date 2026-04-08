<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Exchange-rate provider selection
    |--------------------------------------------------------------------------
    |
    | Switch providers here without touching application code.
    |
    */
    'primary' => env('CURRENCY_PROVIDER_PRIMARY', 'nbu'),
    'fallback' => env('CURRENCY_PROVIDER_FALLBACK', 'er_api'),

    'cache_ttl' => (int) env('CURRENCY_CACHE_TTL', 600), //10 minutes

    'providers' => [
        'nbu' => [
            'base_url' => env('CURRENCY_PROVIDER_NBU_BASE_URL', 'https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange'),
            'timeout' => (int) env('CURRENCY_PROVIDER_NBU_TIMEOUT', 2),
            'options' => [
                'json' => '',
            ],
        ],
        'er_api' => [
            'base_url' => env('CURRENCY_PROVIDER_ER_API_BASE_URL', 'https://open.er-api.com/v6/latest/UAH'),
            'timeout' => (int) env('CURRENCY_PROVIDER_ER_API_TIMEOUT', 3),
            'options' => [],
        ],
    ],
];
