<?php

/*
|--------------------------------------------------------------------------
| Trusted Proxies Configuration
|--------------------------------------------------------------------------
|
| Dibaca oleh Illuminate\Http\Middleware\TrustProxies melalui
| config('trustedproxy.proxies') agar kompatibel penuh dengan
| `php artisan config:cache` (tanpa memanggil env() di bootstrap/app.php).
|
*/

return [

    'proxies' => env('TRUSTED_PROXIES')
        ? array_values(array_filter(array_map('trim', explode(',', (string) env('TRUSTED_PROXIES')))))
        : ['127.0.0.1', '10.0.0.0/8', '172.16.0.0/12', '192.168.0.0/16'],

];
