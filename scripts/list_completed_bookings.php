<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Booking;
use Illuminate\Support\Carbon;

$today = Carbon::today()->toDateString();
$bookings = Booking::where('status', 'Completed')
    ->whereDate('booking_date', $today)
    ->with('service')
    ->get();

if ($bookings->isEmpty()) {
    echo "No completed bookings found for today ({$today}).\n";
    // show recent completed bookings for debugging
    $recent = Booking::where('status', 'Completed')->with('service')->orderByDesc('created_at')->take(10)->get();
    if ($recent->isEmpty()) {
        echo "No completed bookings in DB at all.\n";
    } else {
        echo "Recent completed bookings (any date):\n";
        foreach ($recent as $b) {
            $svc = $b->service?->service_name ?? 'N/A';
            $price = $b->service?->price ?? 0;
            echo "- ID {$b->id} | {$b->customer_name} | date={$b->booking_date} | status={$b->status} | service={$svc} | price=K".number_format($price,2)."\n";
        }
    }
    exit;
}

$total = $bookings->sum(fn($b) => (float) ($b->service?->price ?? 0));

echo "Completed bookings for today ({$today}): " . $bookings->count() . "\n";
echo "Computed total: K" . number_format($total, 2) . "\n";
foreach ($bookings as $b) {
    $svc = $b->service?->service_name ?? 'N/A';
    $price = $b->service?->price ?? 0;
    echo "- ID {$b->id} | {$b->customer_name} | date={$b->booking_date} | status={$b->status} | service={$svc} | price=K".number_format($price,2)."\n";
}
