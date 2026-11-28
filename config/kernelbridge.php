<?php

return [
    'api_url' => rtrim(env('KERNELBRIDGE_API_URL', ''), '/'),
    'product_code' => env('KERNELBRIDGE_PRODUCT_CODE', 'EDUNEXA'),
    'api_token' => env('KERNELBRIDGE_API_TOKEN', ''),
    'license_key' => env('KERNELBRIDGE_LICENSE_KEY', ''),
    'cache_signing_key' => env('KERNELBRIDGE_CACHE_SIGNING_KEY', ''),
    'verification_interval' => max(1, (int) env('KERNELBRIDGE_VERIFICATION_INTERVAL', 15)),
    'offline_grace_hours' => max(1, (int) env('KERNELBRIDGE_OFFLINE_GRACE_HOURS', 72)),
];