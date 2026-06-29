<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Booking;

$booking = Booking::latest()->first();
if ($booking) {
    print_r($booking->toArray());
} else {
    echo "No bookings found\n";
}
