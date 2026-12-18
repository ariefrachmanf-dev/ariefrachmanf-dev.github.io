<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Backend demo Ruang Klaim
    |--------------------------------------------------------------------------
    |
    | URL Cloudflare Worker demo yang sudah berjalan. Diisi lewat .env
    | (RUANG_KLAIM_API_URL). Bila kosong, panel status database dan AI
    | demo berjalan dalam mode simulasi lokal.
    |
    */

    'api_url' => env('RUANG_KLAIM_API_URL', ''),

    'demo_mode' => env('RUANG_KLAIM_DEMO_MODE', true),

    'hospital' => [
        'name' => 'RS Tunas Sehat',
        'environment' => 'Lingkungan demo',
    ],


];
