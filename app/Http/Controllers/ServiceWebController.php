<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceWebController extends Controller
{
    // 1. Display list of all services
    public function index()
    {
        $services = Service::all();
        return view('analytics', compact('services'));
    }

    // 2. Save a brand new service
    public function store(Request $request)
{
    $validated = $request->validate([
        'service_name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'duration' => 'required|integer',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('services', 'public');
    }

    Service::create($validated);

    return redirect('/analytics')->with('success', 'Service added!');
}

public function update(Request $request, $id)
{
    $service = Service::findOrFail($id);

    $validated = $request->validate([
        'service_name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'duration' => 'required|integer',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('services', 'public');
    }

    $service->update($validated);

    return redirect('/analytics')->with('success', 'Service updated!');
}

    // 4. Delete a service (Added missing method)
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect('/analytics')->with('success', 'Service deleted successfully!');
    }
}