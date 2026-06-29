<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$reference = 'DH-83UFGR86-1782484518';
$transactionId = '5465588162';
$baseUrl = env('ZYNLEPAY_BASE_URL');
$methods = ['getTransactionStatus', 'checkStatus', 'queryTransaction', 'transactionStatus', 'status', 'getStatus'];

foreach ($methods as $method) {
    $payload = [
        'auth' => [
            'merchant_id' => env('ZYNLEPAY_MERCHANT_CODE'),
            'api_id' => env('ZYNLEPAY_API_ID'),
            'api_key' => env('ZYNLEPAY_API_KEY'),
            'channel' => 'momo',
        ],
        'data' => [
            'method' => $method,
            'reference_no' => $reference,
            'transaction_id' => $transactionId,
        ],
    ];

    echo "Trying {$method}\n";
    $response = Http::withoutVerifying()->withHeaders([
        'Content-Type' => 'application/json',
        'Accept' => 'application/json',
    ])->post($baseUrl . '/zynlepay/jsonapi', $payload);

    echo 'Status: ' . $response->status() . PHP_EOL;
    echo $response->body() . PHP_EOL;
    echo "---\n";
}
