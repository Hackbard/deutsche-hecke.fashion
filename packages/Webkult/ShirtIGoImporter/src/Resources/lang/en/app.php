<?php

return [
    'configuration' => [
        'index' => [
            'shirtigo' => [
                'title'   => 'Shirtigo',
                'info'    => 'Configuration for Shirtigo API integration',
                'settings' => [
                    'title'   => 'Settings',
                    'info'    => 'Manage Shirtigo API settings',
                    'api'     => [
                        'title'         => 'API Configuration',
                        'info'          => 'Configure API key and base URL',
                        'api-key'       => 'API Key',
                        'api-key-info'  => 'Your Shirtigo API key',
                        'base-url'      => 'Base URL',
                        'base-url-info' => 'The base URL of the Shirtigo API',
                    ],
                    'cache'   => [
                        'title'            => 'Cache Settings',
                        'info'             => 'Configure caching behavior for API requests',
                        'cache-enabled'    => 'Enable Cache',
                        'cache-enabled-info' => 'Enables caching of API responses',
                        'cache-ttl'        => 'Cache TTL (Seconds)',
                        'cache-ttl-info'   => 'Time in seconds that cache entries remain valid',
                    ],
                    'retry'  => [
                        'title'              => 'Retry Settings',
                        'info'               => 'Configure how many times failed requests should be retried',
                        'retry-attempts'     => 'Number of Retry Attempts',
                        'retry-attempts-info' => 'Number of attempts to retry a failed request (0-10)',
                    ],
                    'logging' => [
                        'title'               => 'Logging Settings',
                        'info'                => 'Configure logging of API requests',
                        'logging-enabled'     => 'Enable Logging',
                        'logging-enabled-info' => 'Enables logging of all API requests',
                    ],
                ],
            ],
        ],
    ],
];

