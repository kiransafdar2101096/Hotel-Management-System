<?php

return [

    // Symbol shown in front of prices.
    'currency' => env('HOTEL_CURRENCY', '$'),

    // The admin account created by "php artisan db:seed".
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
