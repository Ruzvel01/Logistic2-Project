<?php



namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleRequest;
use Illuminate\Http\Request;

class VehicleManagementController extends Controller
{
public function index(Request $request)
{
    $search = $request->input('search');

    // 1. Pagination para sa Requests
    $requests = VehicleRequest::latest()
        ->paginate(5, ['*'], 'req_page')
        ->appends($request->all()); // I-append lahat ng inputs

    // 2. Pagination para sa Master List
    $vehicles = Vehicle::query()
        ->when($search, function($query, $search) {
            $query->where('plate_no', 'LIKE', "%{$search}%")
                  ->orWhere('model', 'LIKE', "%{$search}%");
        })
        ->latest()
        ->paginate(10, ['*'], 'veh_page')
        ->appends($request->all()); // I-append lahat ng inputs

    $monitoringVehicles = Vehicle::where('monitoring_status', 'Submitted')
        ->latest()
        ->get();

    return view('vehicleslist.index', compact('requests', 'vehicles', 'monitoringVehicles'));
}


public function store(Request $request)
{
    $validated = $request->validate([
        'plate_no' => 'required|unique:vehicles,plate_no',
        'model'    => 'required|string',
        'type'     => 'required',
        'engine_no' => 'nullable|string',
        'chassis_no'=> 'nullable|string',
        'color'    => 'nullable|string',
        'fuel_type'=> 'nullable|string',
        'transmission' => 'nullable|string',
        'status'   => 'required',
    ]);

    $validated['monitoring_status'] = 'Not-Submitted';

    $vehicle = Vehicle::create($validated);

    // If the vehicle is set to Maintenance, create a maintenance record automatically
    if ($vehicle->status === 'Maintenance') {
        \App\Models\Maintenance::create([
            'vehicle_id' => $vehicle->id,
            'description' => 'Initial maintenance upon registration',
            'status' => 'Pending',
            'maintenance_date' => now(),
        ]);
    }

    return back()->with('success', 'Vehicle registered successfully!');
}


    // Update Vehicle
public function update(Request $request, $id)
{
    $vehicle = Vehicle::findOrFail($id);
    
    $validated = $request->validate([
        'plate_no' => 'required|unique:vehicles,plate_no,' . $vehicle->id,
        'model'    => 'required|string',
        'type'     => 'required',
        'status'   => 'required',
        'engine_no'  => 'nullable|string',
        'chassis_no' => 'nullable|string',
        'color'      => 'nullable|string',
        'fuel_type'  => 'nullable|string',
        'transmission' => 'nullable|string',
    ]);

    $previousStatus = $vehicle->status; // <-- Save old status

    $vehicle->update($validated);

    // If the status was changed to Maintenance, create a maintenance record automatically
    if ($validated['status'] === 'Maintenance' && $previousStatus !== 'Maintenance') {
        \App\Models\Maintenance::create([
            'vehicle_id' => $vehicle->id,
            'description' => 'Maintenance triggered by status update',
            'status' => 'Pending',
            'maintenance_date' => now(),
        ]);
    }

    return redirect()->back()->with('success', 'Vehicle updated successfully!');
}


// Delete Vehicle
public function destroy($id)
{
    $vehicle = Vehicle::findOrFail($id);
    $vehicle->delete();

    return redirect()->back()->with('success', 'Vehicle deleted successfully!');
}

public function statusIndex(Request $request)
{
    // Simulan ang query para sa mga active vehicles lang
    $query = Vehicle::whereIn('status', ['Active', 'In-Use', 'Maintenance']);

    // FILTER: Search Plate or Model
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('plate_no', 'like', '%' . $request->search . '%')
              ->orWhere('model', 'like', '%' . $request->search . '%');
        });
    }

    // FILTER: Vehicle Type
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // FILTER: Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Kunin ang filtered results
    $allVehicles = $query->latest('updated_at')->get();

    // Bilangin ang bawat status para sa mga Card Boxes (Overall stats ito)
    $counts = [
        'active'   => Vehicle::where('status', 'Active')->count(),
        'in_use'      => Vehicle::where('status', 'In-Use')->count(),
        'maintenance' => Vehicle::where('status', 'Maintenance')->count(),
        'total'       => Vehicle::whereIn('status', ['Active', 'In-Use', 'Maintenance'])->count(),
    ];
    
    return view('vehicles.status', compact('allVehicles', 'counts'));
}
public function setAvailable($id)
{
    $vehicle = Vehicle::findOrFail($id);

    $vehicle->monitoring_status = 'Submitted';

    // Only set to Active if not already in Maintenance
    if ($vehicle->status !== 'Maintenance') {
        $vehicle->status = 'Active';
    }

    $vehicle->save();

    return back()->with('success', 'Vehicle submitted to monitoring!');
}



public function edit($id)
{
    $vehicle = Vehicle::findOrFail($id);
    return view('vehicleslist.edit', compact('vehicle'));
}

}