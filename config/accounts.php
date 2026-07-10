<?php

return [
    'seed_on_boot' => env('SEED_ACCOUNTS_ON_BOOT', false),

    'admin' => [
        'name' => env('ADMIN_NAME'),
        'username' => env('ADMIN_USERNAME'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'lecturer' => [
        'name' => env('DOSEN_NAME'),
        'username' => env('DOSEN_USERNAME'),
        'email' => env('DOSEN_EMAIL'),
        'password' => env('DOSEN_PASSWORD'),
        'phone' => env('DOSEN_PHONE'),
        'program_studi' => env('DOSEN_PROGRAM_STUDI'),
    ],
];
