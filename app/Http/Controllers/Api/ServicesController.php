<?php

namespace App\Http\Controllers\Api;

use App\Models\Service;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServicesController extends Controller
{public function index(Request $request)
{
    $services = Service::all()->map(function ($service) {
        $service->image_url = $service->image ? asset('storage/' . $service->image) : null;
        return $service;
    });

    // If the request route explicitly contains 'api/' (like your Flutter mobile app)
    if ($request->is('api/*')) {
        return response()->json($services);
    }

    // Default for web browser views
    return view('analytics', compact('services'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $service = Service::create($validated);

        return response()->json([
            'message' => 'Service created successfully.',
            'service' => $service
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $service->update($request->all());

        return response()->json([
            'message' => 'Service updated successfully.',
            'service' => $service
        ]);
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return response()->json([
            'message' => 'Service deleted successfully.'
        ]);
    }
}