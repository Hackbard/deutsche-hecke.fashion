<?php

return [
    [
        'key'  => 'shirtigo',
        'name' => 'shirtigoimporter::app.configuration.index.shirtigo.title',
        'info' => 'shirtigoimporter::app.configuration.index.shirtigo.info',
        'sort' => 100,
    ], [
        'key'  => 'shirtigo.settings',
        'name' => 'shirtigoimporter::app.configuration.index.shirtigo.settings.title',
        'info' => 'shirtigoimporter::app.configuration.index.shirtigo.settings.info',
        'sort' => 1,
    ], [
        'key'    => 'shirtigo.settings.api',
        'name'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.api.title',
        'info'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.api.info',
        'sort'   => 1,
        'fields' => [
            [
                'name'       => 'api_key',
                'title'      => 'shirtigoimporter::app.configuration.index.shirtigo.settings.api.api-key',
                'info'       => 'shirtigoimporter::app.configuration.index.shirtigo.settings.api.api-key-info',
                'type'       => 'password',
                'validation' => 'required',
            ], [
                'name'       => 'base_url',
                'title'      => 'shirtigoimporter::app.configuration.index.shirtigo.settings.api.base-url',
                'info'       => 'shirtigoimporter::app.configuration.index.shirtigo.settings.api.base-url-info',
                'type'       => 'text',
                'default'    => 'https://cockpit.shirtigo.com/api/',
                'validation' => 'required|url',
            ],
        ],
    ], [
        'key'    => 'shirtigo.settings.cache',
        'name'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.cache.title',
        'info'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.cache.info',
        'sort'   => 2,
        'fields' => [
            [
                'name'    => 'cache_enabled',
                'title'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.cache.cache-enabled',
                'info'    => 'shirtigoimporter::app.configuration.index.shirtigo.settings.cache.cache-enabled-info',
                'type'    => 'boolean',
                'default' => true,
            ], [
                'name'       => 'cache_ttl',
                'title'      => 'shirtigoimporter::app.configuration.index.shirtigo.settings.cache.cache-ttl',
                'info'       => 'shirtigoimporter::app.configuration.index.shirtigo.settings.cache.cache-ttl-info',
                'type'       => 'text',
                'default'    => '3600',
                'validation' => 'required|integer|min:0',
            ],
        ],
    ], [
        'key'    => 'shirtigo.settings.retry',
        'name'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.retry.title',
        'info'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.retry.info',
        'sort'   => 3,
        'fields' => [
            [
                'name'       => 'retry_attempts',
                'title'      => 'shirtigoimporter::app.configuration.index.shirtigo.settings.retry.retry-attempts',
                'info'       => 'shirtigoimporter::app.configuration.index.shirtigo.settings.retry.retry-attempts-info',
                'type'       => 'text',
                'default'    => '3',
                'validation' => 'required|integer|min:0|max:10',
            ],
        ],
    ], [
        'key'    => 'shirtigo.settings.logging',
        'name'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.logging.title',
        'info'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.logging.info',
        'sort'   => 4,
        'fields' => [
            [
                'name'    => 'logging_enabled',
                'title'   => 'shirtigoimporter::app.configuration.index.shirtigo.settings.logging.logging-enabled',
                'info'    => 'shirtigoimporter::app.configuration.index.shirtigo.settings.logging.logging-enabled-info',
                'type'    => 'boolean',
                'default' => true,
            ],
        ],
    ],
];

