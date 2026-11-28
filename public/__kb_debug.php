<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
header('Content-Type: application/json');
echo json_encode(['token' => config('kernelbridge-licensing.api_token') ?? null, 'env' => env('KERNELBRIDGE_API_TOKEN') ?? null, 'url' => env('KERNELBRIDGE_API_URL') ?? null, 'product' => env('KERNELBRIDGE_PRODUCT_CODE') ?? null], JSON_PRETTY_PRINT);
