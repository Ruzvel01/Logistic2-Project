<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    /**
     * Show reservation page
     */
public function index(Request $request)
{
    $activeVehicles = Vehicle::where('status', 'Active')->get();
    $query = Reservation::with('vehicle');

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('reserved_by', 'like', "%$search%")
              ->orWhere('status', 'like', "%$search%")
              ->orWhereHas('vehicle', function($v) use ($search) {
                  $v->where('plate_no', 'like', "%$search%")
                    ->orWhere('model', 'like', "%$search%");
              });
        });
    }

    $reservations = $query->orderBy('start_time', 'desc')->get();

    // Dito natin kukunin ang 'Pending' requests (kung may status ka na 'Pending')
    // Kung wala pa, maaari mong i-filter ang 'Reserved' status bilang requests.
    $pendingRequests = Reservation::with('vehicle')->where('status', 'Pending')->get();

    $reservedDates = [];
    foreach ($activeVehicles as $vehicle) {
         $reservedDates[$vehicle->id] = Reservation::where('vehicle_id', $vehicle->id)
        ->whereIn('status', ['Reserved', 'Dispatched']) // include dispatched
        ->pluck(DB::raw('DATE(start_time)'))
        ->toArray();
    }

    return view('reservations.index', compact('activeVehicles', 'reservations', 'reservedDates', 'pendingRequests'));
}

    /**
     * Store reservation
     */
    public function store(Request $request)
{
    $request->validate([
        'vehicle_id'  => 'required|exists:vehicles,id',
        'reserved_by'=> 'required|string|max:255',
        'start_time' => 'required|date',
        'end_time'   => 'required|date|after:start_time',
    ]);

    if ($this->hasConflict(
        $request->vehicle_id,
        $request->start_time,
        $request->end_time
    )) {
        return redirect()->route('reservations.index')
                         ->with('error', 'This vehicle is already reserved on the selected date/time.');
    }

    Reservation::create([
        'vehicle_id'  => $request->vehicle_id,
        'reserved_by'=> $request->reserved_by,
        'start_time' => $request->start_time,
        'end_time'   => $request->end_time,
        'purpose'    => $request->purpose,
        'status'     => 'Reserved',
    ]);

    return redirect()->route('reservations.index')
                     ->with('success', 'Vehicle reserved successfully.');
}

    /**
     * Conflict checker (NO OVERLAP ALLOWED)
     */
private function hasConflict($vehicleId, $start, $end)
{
    return Reservation::where('vehicle_id', $vehicleId)
        // Imbes na 'Reserved' lang, isama natin ang 'Dispatched' sa conflict check
        ->whereIn('status', ['Reserved', 'Dispatched']) 
        ->where(function ($query) use ($start, $end) {
            $query->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<=', $start)
                  ->where('end_time', '>', $start);
            })->orWhere(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                  ->where('end_time', '>=', $end);
            })->orWhere(function ($q) use ($start, $end) {
                $q->where('start_time', '>=', $start)
                  ->where('end_time', '<=', $end);
            });
        })
        ->exists();
}
public function destroy($id)
{
    $reservation = Reservation::findOrFail($id);
    $reservation->delete();

    return redirect()->back()->with('success', 'Reservation deleted successfully.');
}
}