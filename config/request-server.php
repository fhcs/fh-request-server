<?php

return [
    'rabbit' => [
        'request' => env('RABBIT_REQUEST_QUEUE', 'request_server'),
        'mail' => env('RABBIT_MAIL_QUEUE', 'sender'),
        'sms' => env('RABBIT_SMS_QUEUE', 'sender'),

        // Переопределение параметров соединения из config/rabbit.php.
        'connection' => [],

        'rpc' => [
            'attempts' => 3,
            'backoff_ms' => [100, 300],
            'idempotent_prefixes' => ['get_', 'find_'],
        ],
    ],
];
