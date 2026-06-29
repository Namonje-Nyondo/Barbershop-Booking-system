<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;

class DashboardController extends Controller
{
    private const STATUS_COMPLETED = 'Completed';
    private const ACTIVE_STATUSES  = ['Pending', 'Confirmed'];

    public function index()
    {
        // 1. Today's revenue + all-time completed revenue in a single query
        $revenue = Booking::join('services', 'bookings.service_id', '=', 'services.id')
            ->where('bookings.status', self::STATUS_COMPLETED)
            ->selectRaw('
                SUM(services.price) as total_completed_revenue,
                SUM(CASE WHEN bookings.booking_date = ? THEN services.price ELSE 0 END) as today_revenue
            ', [today()->toDateString()])
            ->first();

        $todayRevenue          = (float) ($revenue->today_revenue ?? 0);
        $totalCompletedRevenue = (float) ($revenue->total_completed_revenue ?? 0);

        // 2. Active appointments (Pending or Confirmed)
        $activeBookings = Booking::whereIn('status', self::ACTIVE_STATUSES)->count();

        // 3. Total services offered
        $servicesCount = Service::count();

        // 4. Most popular service (by booking count)
        $mostPopularService = Booking::selectRaw('service_id, COUNT(*) as total')
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->with('service')
            ->first();

        // 5. Next 5 upcoming appointments
        $upcomingAppointments = Booking::with('service')
            ->whereDate('booking_date', '>=', today())
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->take(5)
            ->get();

        return view('index', [
            'todayRevenue'           => $todayRevenue,
            'totalCompletedRevenue'  => $totalCompletedRevenue,
            'activeBookings'         => $activeBookings,
            'servicesCount'          => $servicesCount,
            'mostPopularServiceName' => $mostPopularService?->service?->service_name ?? 'N/A',
            'upcomingAppointments'   => $upcomingAppointments,
        ]);
    }
}