<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Domain automation
    |--------------------------------------------------------------------------
    |
    | No registrar is enabled by default. Add a supported adapter and store
    | credentials in environment variables or a secret manager, never in Git.
    |
    */
    'domains' => [
        'registrar' => env('HOSTPILOT_REGISTRAR'),
        'allow_live_operations' => (bool) env('HOSTPILOT_ALLOW_LIVE_DOMAIN_OPERATIONS', false),
    ],
];
