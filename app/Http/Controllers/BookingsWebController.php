<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingsWebController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $query = Booking::with('service')
            ->when($statusFilter && $statusFilter !== 'All', function ($query) use ($statusFilter) {
                // use explicit operator to avoid any ambiguity
                return $query->where('status', '=', $statusFilter);
            })
            ->latest();

        $bookings = $query->get();

    $statusCounts = Booking::selectRaw('status, count(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status')
        ->toArray();

    $counts = [
        'All' => Booking::count(),
        'Pending' => $statusCounts['Pending'] ?? 0,
        'Confirmed' => $statusCounts['Confirmed'] ?? 0,
        'Completed' => $statusCounts['Completed'] ?? 0,
        'Cancelled' => $statusCounts['Cancelled'] ?? 0,
    ];

    return view('bookingManagement', compact('bookings', 'counts', 'statusFilter'));
}

    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();
        return redirect('/bookingManagement')->with('success', 'Booking cancelled.');
    }
        public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Confirmed,Completed,Cancelled',
        ]);

        Booking::findOrFail($id)->update(['status' => $validated['status']]);

        return redirect('/bookingManagement')->with('success', 'Booking status updated.');
    }
   

// 1. Render the Creation Form
public function create()
{
    $services = Service::all();
    return view('bookings', compact('services'));
}
// 2. Handle DB Persistence Pipeline
public function store(Request $request)
{
    $validated = $request->validate([
        'customer_name' => 'required|string|max:100',
        'customer_phone' => 'required|string|max:20',
        'customer_email' => 'nullable|email|max:255',
        'service_id' => 'required|exists:services,id',
        'booking_date' => 'required|date',
        'booking_time' => 'required',
        'notes' => 'nullable|string',
    ]);

    $validated['status'] = 'Pending';

    Booking::create($validated);

    return redirect('/bookingManagement')->with('success', 'Appointment successfully created!');
}
}