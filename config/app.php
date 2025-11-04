<?php

return [
    'app_name' => 'Shopee-like Auction',
    'app_env' => 'development',
    'app_debug' => true,
    'app_url' => 'http://localhost:8000',
    'timezone' => 'Asia/Jakarta',
    'locale' => 'en',
    'key' => 'base64:YOUR_APP_KEY_HERE',
    'cipher' => 'AES-256-CBC',
    'log' => 'daily',
    'log_level' => 'debug',
    'pagination' => [
        'default' => 10,
        'max' => 50,
    ],
    'rajaongkir' => [
        'key' => 'YOUR_RAJA_ONGKIR_API_KEY',
        'base_url' => 'https://api.rajaongkir.com/starter/',
    ],
];