<?php

return [
    'configuration' => [
        'index' => [
            'shirtigo' => [
                'title'   => 'Shirtigo',
                'info'    => 'Konfiguration für die Shirtigo API-Integration',
                'settings' => [
                    'title'   => 'Einstellungen',
                    'info'    => 'Shirtigo API-Einstellungen verwalten',
                    'api'     => [
                        'title'         => 'API-Konfiguration',
                        'info'          => 'API-Schlüssel und Basis-URL konfigurieren',
                        'api-key'        => 'API-Schlüssel',
                        'api-key-info'   => 'Ihr Shirtigo API-Schlüssel',
                        'base-url'       => 'Basis-URL',
                        'base-url-info'  => 'Die Basis-URL der Shirtigo API',
                    ],
                    'cache'   => [
                        'title'            => 'Cache-Einstellungen',
                        'info'             => 'Cache-Verhalten für API-Anfragen konfigurieren',
                        'cache-enabled'    => 'Cache aktivieren',
                        'cache-enabled-info' => 'Aktiviert das Caching von API-Antworten',
                        'cache-ttl'        => 'Cache-TTL (Sekunden)',
                        'cache-ttl-info'   => 'Zeit in Sekunden, die Cache-Einträge gültig bleiben',
                    ],
                    'retry'  => [
                        'title'              => 'Wiederholungs-Einstellungen',
                        'info'               => 'Konfigurieren Sie, wie oft fehlgeschlagene Anfragen wiederholt werden sollen',
                        'retry-attempts'     => 'Anzahl der Wiederholungsversuche',
                        'retry-attempts-info' => 'Anzahl der Versuche, eine fehlgeschlagene Anfrage zu wiederholen (0-10)',
                    ],
                    'logging' => [
                        'title'               => 'Logging-Einstellungen',
                        'info'                => 'Konfigurieren Sie die Protokollierung von API-Anfragen',
                        'logging-enabled'     => 'Logging aktivieren',
                        'logging-enabled-info' => 'Aktiviert die Protokollierung aller API-Anfragen',
                    ],
                ],
            ],
        ],
    ],
];

