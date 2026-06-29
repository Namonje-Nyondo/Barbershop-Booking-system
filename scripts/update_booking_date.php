<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Booking;
use Illuminate\Support\Carbon;

$id = $argv[1] ?? 7; // default to 7
$booking = Booking::find($id);
if (! $booking) {
    echo "Booking ID {$id} not found\n";
    exit(1);
}
$old = $booking->booking_date;
$booking->booking_date = Carbon::today()->toDateString();
$booking->save();

echo "Updated booking ID {$id} date from {$old} to {$booking->booking_date}\n";
