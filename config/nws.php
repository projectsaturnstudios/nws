<?php

return [
    /*
    |--------------------------------------------------------------------------
    | National Weather Service API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the National Weather Service API integration.
    | The NWS API is free and requires no API key.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | API Base Configuration
    |--------------------------------------------------------------------------
    */
    'api' => [
        'base_url' => env('NWS_BASE_URL', 'https://api.weather.gov'),
        'user_agent' => env('NWS_USER_AGENT', 'Laravel NWS Package (contact@projectsaturnstudios.com)'),
        'timeout' => env('NWS_TIMEOUT', 30),
        'retry' => [
            'times' => env('NWS_RETRY_TIMES', 3),
            'sleep' => env('NWS_RETRY_SLEEP', 1000), // milliseconds
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Caching Configuration
    |--------------------------------------------------------------------------
    |
    | Configure caching behavior for API responses to improve performance
    | and reduce API calls to the National Weather Service.
    |
    */
    'cache' => [
        'enabled' => env('NWS_CACHE_ENABLED', true),
        'store' => env('NWS_CACHE_STORE', null),
        'prefix' => env('NWS_CACHE_PREFIX', 'nws'),
        
        // Cache TTL (Time To Live) in seconds for different data types
        'ttl' => [
            'points' => env('NWS_CACHE_TTL_POINTS', 3600), // 1 hour - grid info rarely changes
            'forecast' => env('NWS_CACHE_TTL_FORECAST', 1800), // 30 minutes - forecasts update regularly
            'hourly' => env('NWS_CACHE_TTL_HOURLY', 900), // 15 minutes - hourly data changes frequently
            'current' => env('NWS_CACHE_TTL_CURRENT', 600), // 10 minutes - current conditions change often
            'alerts' => env('NWS_CACHE_TTL_ALERTS', 300), // 5 minutes - alerts are time-sensitive
            'observations' => env('NWS_CACHE_TTL_OBSERVATIONS', 600), // 10 minutes
            'stations' => env('NWS_CACHE_TTL_STATIONS', 7200), // 2 hours - station info rarely changes
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Location Configuration
    |--------------------------------------------------------------------------
    |
    | Set default coordinates for quick access. These are used by helper
    | methods like forTampa(), forMiami(), etc.
    |
    */
    'locations' => [
        'default' => [
            'latitude' => env('NWS_DEFAULT_LATITUDE', 27.9506),
            'longitude' => env('NWS_DEFAULT_LONGITUDE', -82.4572),
        ],
        
        // Predefined Florida locations
        'tampa' => ['latitude' => 27.9506, 'longitude' => -82.4572],
        'miami' => ['latitude' => 25.7617, 'longitude' => -80.1918],
        'orlando' => ['latitude' => 28.5383, 'longitude' => -81.3792],
        'jacksonville' => ['latitude' => 30.3322, 'longitude' => -81.6557],
        'tallahassee' => ['latitude' => 30.4518, 'longitude' => -84.2807],
    ],

    /*
    |--------------------------------------------------------------------------
    | Units Configuration
    |--------------------------------------------------------------------------
    |
    | Configure default units for weather data. The NWS API supports
    | both US customary units and metric (SI) units.
    |
    */
    'units' => [
        'default' => env('NWS_DEFAULT_UNITS', 'us'), // 'us' or 'si'
        'temperature' => env('NWS_TEMPERATURE_UNIT', 'F'), // 'F' or 'C'
        'wind_speed' => env('NWS_WIND_SPEED_UNIT', 'mph'), // 'mph' or 'kph'
        'pressure' => env('NWS_PRESSURE_UNIT', 'inHg'), // 'inHg' or 'mb'
        'distance' => env('NWS_DISTANCE_UNIT', 'mi'), // 'mi' or 'km'
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Flags
    |--------------------------------------------------------------------------
    |
    | Enable or disable specific features of the NWS package.
    |
    */
    'features' => [
        'forecast_icons' => env('NWS_FEATURE_FORECAST_ICONS', true),
        'detailed_forecast' => env('NWS_FEATURE_DETAILED_FORECAST', true),
        'hourly_forecast' => env('NWS_FEATURE_HOURLY_FORECAST', true),
        'weather_alerts' => env('NWS_FEATURE_WEATHER_ALERTS', true),
        'observations' => env('NWS_FEATURE_OBSERVATIONS', true),
        'radar_stations' => env('NWS_FEATURE_RADAR_STATIONS', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    |
    | Configure logging behavior for API requests and responses.
    |
    */
    'logging' => [
        'enabled' => env('NWS_LOGGING_ENABLED', false),
        'channel' => env('NWS_LOG_CHANNEL', 'default'),
        'level' => env('NWS_LOG_LEVEL', 'info'),
        'log_requests' => env('NWS_LOG_REQUESTS', false),
        'log_responses' => env('NWS_LOG_RESPONSES', false),
        'log_cache_hits' => env('NWS_LOG_CACHE_HITS', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Error Handling Configuration
    |--------------------------------------------------------------------------
    |
    | Configure how the package handles API errors and failures.
    |
    */
    'error_handling' => [
        'throw_on_api_error' => env('NWS_THROW_ON_API_ERROR', true),
        'fallback_to_cache' => env('NWS_FALLBACK_TO_CACHE', true),
        'max_cache_age_fallback' => env('NWS_MAX_CACHE_AGE_FALLBACK', 86400), // 24 hours
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting Configuration
    |--------------------------------------------------------------------------
    |
    | The NWS API doesn't have published rate limits, but it's good practice
    | to be respectful with API usage.
    |
    */
    'rate_limiting' => [
        'enabled' => env('NWS_RATE_LIMITING_ENABLED', false),
        'requests_per_minute' => env('NWS_REQUESTS_PER_MINUTE', 60),
        'burst_limit' => env('NWS_BURST_LIMIT', 10),
    ],
];
