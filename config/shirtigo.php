<?php

$getConfig = function (string $key, mixed $default = null): mixed {
    if (!app()->bound('system_config')) {
        return env('SHIRTIGO_' . strtoupper(str_replace('.', '_', $key)), $default);
    }

    try {
        $value = system_config()->getConfigData('shirtigo.settings.' . $key);
        return $value !== null && $value !== '' ? $value : $default;
    } catch (\Exception $e) {
        return env('SHIRTIGO_' . strtoupper(str_replace('.', '_', $key)), $default);
    }
};

return [
    'api_key' => $getConfig('api.api_key') ?: env('SHIRTIGO_API_KEY', ''),
    'base_url' => $getConfig('api.base_url', 'https://cockpit.shirtigo.com/api/') ?: env('SHIRTIGO_BASE_URL', 'https://cockpit.shirtigo.com/api/'),
    
    'cache' => [
        'enabled' => filter_var($getConfig('cache.cache_enabled', true), FILTER_VALIDATE_BOOLEAN, ['flags' => FILTER_NULL_ON_FAILURE]) ?? env('SHIRTIGO_CACHE_ENABLED', true) !== false,
        'ttl' => (int) ($getConfig('cache.cache_ttl', 3600) ?: env('SHIRTIGO_CACHE_TTL', 3600)),
        'prefix' => 'shirtigo_',
    ],
    
    'retry' => [
        'attempts' => (int) ($getConfig('retry.retry_attempts', 3) ?: env('SHIRTIGO_RETRY_ATTEMPTS', 3)),
        'delay' => (int) env('SHIRTIGO_RETRY_DELAY', 1000),
    ],
    
    'timeout' => [
        'connect' => (int) env('SHIRTIGO_CONNECT_TIMEOUT', 30),
        'read' => (int) env('SHIRTIGO_READ_TIMEOUT', 60),
    ],
    
    'logging' => [
        'enabled' => filter_var($getConfig('logging.logging_enabled', true), FILTER_VALIDATE_BOOLEAN, ['flags' => FILTER_NULL_ON_FAILURE]) ?? env('SHIRTIGO_LOGGING_ENABLED', true) !== false,
        'channel' => env('SHIRTIGO_LOG_CHANNEL', 'default'),
    ],
];