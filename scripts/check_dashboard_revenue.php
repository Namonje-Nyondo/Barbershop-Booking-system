<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Booking;
use Illuminate\Support\Carbon;

$today = Carbon::today()->toDateString();
$bookings = Booking::whereDate('booking_date', $today)
    ->where('status', 'Completed')
    ->with('service')
    ->get();

$sum = $bookings->sum(fn($b) => (float) ($b->service->price ?? 0));

echo "Date: {$today}\n";
echo "Completed bookings count: " . $bookings->count() . "\n";
echo "Computed revenue: K" . number_format($sum, 2) . "\n\n";

foreach ($bookings as $b) {
    $serviceName = $b->service?->service_name ?? 'N/A';
    $price = $b->service?->price ?? 0;
    echo "- {$b->customer_name} | {$serviceName} | K" . number_format($price,2) . "\n";
}
