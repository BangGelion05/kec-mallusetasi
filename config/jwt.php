<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JWT Secret Key & Algorithm
    |--------------------------------------------------------------------------
    | Kunci rahasia untuk menandatangani token JWT secara kriptografis (HMAC SHA-256).
    | Sesuai spesifikasi RFC 7519 (https://www.jwt.io/introduction#what-is-json-web-token)
    */
    'secret' => env('JWT_SECRET', env('APP_KEY')),

    'algo' => env('JWT_ALGO', 'HS256'),

    /*
    | Masa berlaku token dalam menit (default: 120 menit / 2 jam)
    */
    'ttl' => (int) env('JWT_TTL', 120),

    /*
    | Nama HttpOnly cookie untuk menyimpan token JWT pada browser klien
    */
    'cookie_name' => 'jwt_token',
];

