<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Payment;

$p = Payment::latest()->first();
if ($p) {
    echo json_encode([
        'id' => $p->id,
        'reference' => $p->reference,
        'transaction_id' => $p->transaction_id,
        'status' => $p->status,
        'response_code' => $p->response_code,
        'response_description' => $p->response_description,
        'created_at' => $p->created_at?->toDateTimeString(),
    ], JSON_PRETTY_PRINT), PHP_EOL;
} else {
    echo "no payments\n";
}
