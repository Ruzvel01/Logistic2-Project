<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    // Show all maintenances
   public function index()
{
    $maintenances = Maintenance::with('vehicle')->latest()->get();

    // Only active vehicles can be selected for maintenance
    $vehicles = Vehicle::where('status', 'Active')->get();

    return view('maintenance.index', compact('maintenances', 'vehicles'));
}


    // Show create form
    public function create()
    {
        $vehicles = Vehicle::whereIn('status', ['Active', 'In-Use'])->get();
        return view('maintenance.create', compact('vehicles'));
    }

    // Store maintenance and set vehicle status to Maintenance
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'description' => 'required|string',
            'cost' => 'nullable|numeric',
            'maintenance_date' => 'nullable|date',
        ]);

        Maintenance::create($validated);

        // Set vehicle to maintenance
        $vehicle = Vehicle::find($validated['vehicle_id']);
        $vehicle->status = 'Maintenance';
        $vehicle->save();

        return redirect()->route('maintenance.index')->with('success', 'Maintenance record added and vehicle updated!');
    }

    // Update maintenance status
    public function updateStatus($id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $maintenance->status = 'Completed';
        $maintenance->save();

        // Optional: set vehicle back to Active
        $vehicle = $maintenance->vehicle;
        $vehicle->status = 'Active';
        $vehicle->save();

        return back()->with('success', 'Maintenance completed and vehicle status updated!');
    }

    // Delete maintenance record
    public function destroy($id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $maintenance->delete();

        return back()->with('success', 'Maintenance record deleted!');
    }
}