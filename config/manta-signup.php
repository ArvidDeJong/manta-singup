<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Manta Signup Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can adjust the configuration for the Manta Signup package.
    |
    */

    // Route prefix for the signup module
    'route_prefix' => 'cms/signup',

    // Database settings
    'database' => [
        'table_name' => 'signups',
    ],

    // Email settings
    'email' => [
        'from' => [
            'address' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
            'name' => env('MAIL_FROM_NAME', 'Manta Signup'),
        ],
        'enabled' => true,
        'default_subject' => 'New signup form message',
        'default_receivers' => env('MAIL_TO_ADDRESS', 'admin@example.com'),
    ],

    // UI settings
    'ui' => [
        'items_per_page' => 25,
        'show_breadcrumbs' => true,
    ],


];
