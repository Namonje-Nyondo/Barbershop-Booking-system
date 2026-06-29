<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingsController extends Controller
{
    // Display all bookings (Admin)
    public function index()
    {
        // MATCHES: bookings::with()
        return response()->json(Booking::with('service')->get());
    }

    // Create a new booking
    public function store(Request $request)
    {
        // MATCHES: Your exact database column names
        $validated = $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'service_id'     => 'required|exists:services,id', 
            'booking_date'   => 'required|date',
            'booking_time'   => 'required',
            'notes'          => 'nullable|string',
        ]);

        $validated['status'] = 'Pending';

        // MATCHES: bookings::create()
        $booking = Booking::create($validated);

        return response()->json([
            'message' => 'Booking created successfully.',
            'booking' => $booking
        ], 201);
    }

    // Update a booking
    public function update(Request $request, $id)
    {
        // MATCHES: bookings::findOrFail()
        $booking = Booking::findOrFail($id);

        $booking->update($request->all());

        return response()->json([
            'message' => 'Booking updated successfully.',
            'booking' => $booking
        ]);
    }

    // Delete a booking
    public function destroy($id)
    {
        // MATCHES: bookings::findOrFail()
        $booking = Booking::findOrFail($id);

        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted successfully.'
        ]);
    }

    // Provide data needed to create a booking (for API clients)
    public function create()
    {
        // Return available services so a client can build a booking form
        $servicesList = Service::all();

        return response()->json([
            'message' => 'Create booking data',
            'services' => $servicesList
        ]);
    }
}
