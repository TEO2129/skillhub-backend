<?php

return [

    'defaults' => [
        'guard'     => 'web',
        'passwords' => 'utilisateurs',
    ],

    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'utilisateurs',
        ],

        'api' => [
            'driver'   => 'jwt',
            'provider' => 'utilisateurs',
        ],
    ],

    'providers' => [
        // Provider pointant vers le modèle Utilisateur (table : utilisateur)
        'utilisateurs' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Utilisateur::class,
        ],
    ],

    'passwords' => [
        'utilisateurs' => [
            'provider' => 'utilisateurs',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];