<?php

return [
    'disks' => [
        'users' => env('USER_AVATAR_DISK', env('MEDIA_DISK', 'public')),
        'products' => env('PRODUCT_IMAGE_DISK', env('MEDIA_DISK', 'public')),
        'logos' => env('STORE_LOGO_DISK', env('MEDIA_DISK', 'public')),
    ],

    'directories' => [
        'users' => 'users/profile-photos',
        'products' => 'products/images',
        'logos' => 'users/theme-logos',
    ],

    'temporary_url_expiration' => (int) env('MEDIA_TEMP_URL_MINUTES', 15),

    'max_uploads' => [
        'user_avatar_kb' => 5120,
        'product_image_kb' => 10240,
        'logo_kb' => 5120,
    ],
];
