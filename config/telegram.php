<?php

return [
    'bots' => [
        'mybot' => [
            'token' => env('TELEGRAM_BOT_TOKEN'),
            'async_requests' => false,
            'http_client_handler' => null,
            'resolve_command_dependencies' => true,
            'command' => [],
        ],
    ],

    'default' => 'mybot',
];