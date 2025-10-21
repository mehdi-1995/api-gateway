<?php

return [
    'api_key' => env('GATEWAY_API_KEY', 'default-test-key'),

    'rate_limiting' => [
        'enabled' => env('GATEWAY_RATE_LIMITING', true),
        'max_attempts' => 60,
        'decay_minutes' => 1,
    ],

    'timeout' => env('GATEWAY_TIMEOUT', 30),

    'circuit_breaker' => [
        'failure_threshold' => env('CIRCUIT_BREAKER_FAILURE_THRESHOLD', 5),
        'timeout' => env('CIRCUIT_BREAKER_TIMEOUT', 60),
    ],

    'cache' => [
        'ttl' => env('CACHE_TTL', 300),
        'enabled' => env('CACHE_ENABLED', true),
    ],
];
