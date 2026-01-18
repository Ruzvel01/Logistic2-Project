<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Reservation;
use App\Models\RemoteDriver; // <- use this instead of App\Models\Driver
use App\Models\Dispatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http; // <-- dito
use Illuminate\Support\Facades\Log;

class DispatchController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('vehicle')
            ->where('status', 'Reserved')
            
            ->get();

        // Fetch available drivers from Driver Portal API
        $drivers = [];
        try {
            $url = config('services.driver_system.url') . '/api/drivers';
            $response = Http::get($url);

            if ($response->successful()) {
                // Decode manually to avoid any wrapping issues
                $drivers = json_decode($response->body(), true);
            } else {
                Log::error('Driver API returned error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                $drivers = [];
            }
        } catch (\Throwable $e) {
            Log::error('Error fetching drivers', ['message' => $e->getMessage()]);
            $drivers = [];
        }

        $activeDispatches = Dispatch::with(['vehicle', 'driver', 'reservation'])
            ->latest()
            ->take(10)
            ->get();

        return view('dispatch.index', compact('reservations', 'drivers', 'activeDispatches'));
    }

    public function dispatchFromReservation(Request $request)
    {
        $request->validate([
            'reservation_id'    => 'required|exists:reservations,id',
            'driver_id'         => 'nullable|integer', // remote driver
            'start_location'    => 'required|string',
            'end_location'      => 'required|string',
            'dispatch_date'     => 'required|date',
            'dispatch_time'     => 'required',
            'estimated_arrival' => 'required|date',
        ]);

        try {
            $result = DB::transaction(function () use ($request) {
                $reservation = Reservation::with('vehicle')->findOrFail($request->reservation_id);
                $vehicle = $reservation->vehicle;

                if ($reservation->status === 'Dispatched') {
                    return ['type' => 'error', 'text' => 'Already dispatched.'];
                }
$reservationDate = \Carbon\Carbon::parse($reservation->start_time)->toDateString();

if ($reservationDate !== now()->toDateString()) {
    return [
        'type' => 'error',
        'text' => 'You can only dispatch this reservation on its scheduled date.'
    ];
}
                // Create dispatch
                Dispatch::create([
                    'reservation_id'    => $reservation->id,
                    'vehicle_id'        => $vehicle->id,
                    'driver_id'         => $request->driver_id, // just store the ID
                    'start_location'    => $request->start_location,
                    'end_location'      => $request->end_location,
                    'dispatch_date'     => $request->dispatch_date,
                    'dispatch_time'     => $request->dispatch_time,
                    'estimated_arrival' => $request->estimated_arrival,
                    'dispatched_at'     => now(),
                ]);

                // Update reservation status
                $reservation->update(['status' => 'Dispatched']);

                // Update vehicle status
                if ($vehicle) {
                    $vehicle->status = 'In-Use';
                    $vehicle->save();
                }

                return ['type' => 'success', 'text' => 'Dispatch created successfully.'];
            });

            return redirect()->route('dispatch.index')->with($result['type'], $result['text']);
        } catch (\Exception $e) {
            Log::error("Dispatch Error: " . $e->getMessage());
            return back()->with('error', 'Error creating dispatch: ' . $e->getMessage());
        }
    }
}
