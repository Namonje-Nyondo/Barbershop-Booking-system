<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$payments = App\Models\Payment::orderBy('id', 'desc')
    ->take(5)
    ->get(['id','reference','transaction_id','status','response_code','payment_status','created_at']);
foreach ($payments as $p) {
    echo implode('|', [
        $p->id,
        $p->reference,
        $p->transaction_id ?? 'NULL',
        $p->status,
        $p->payment_status,
        $p->response_code ?? 'NULL',
        $p->created_at,
    ]) . "\n";
}
