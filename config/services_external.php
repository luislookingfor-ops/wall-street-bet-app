<?php

return [
    'api_football' => [
        'key' => env('API_FOOTBALL_KEY', ''),
        'host' => env('API_FOOTBALL_HOST', 'v3.football.api-sports.io'),
    ],

    'python' => [
        'path' => env('PYTHON_PATH', 'python'),
    ],

    'openai' => [
        'key' => env('OPENAI_API_KEY', ''),
    ],
];
