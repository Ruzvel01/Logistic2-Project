<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Dispatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DispatchApiController extends Controller
{
    /**
     * GET /api/dispatch
     * Fetch dispatch data
     */
    public function index()
    {
        // Pending reservations
        $reservations = Reservation::with('vehicle')
            ->where('status', 'Reserved')
            ->whereDoesntHave('dispatch')
            ->get();

        // Fetch drivers from Driver Portal API
        $drivers = [];
        try {
            $response = Http::get(env('DRIVER_PORTAL_API_URL') . '/api/drivers');
            if ($response->ok()) {
                $drivers = $response->json();
            }
        } catch (\Exception $e) {
            Log::error("Driver API Error: " . $e->getMessage());
        }

        // Active dispatches
        $activeDispatches = Dispatch::with(['vehicle', 'reservation'])
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'reservations'     => $reservations,
            'drivers'          => $drivers,
            'active_dispatches' => $activeDispatches,
        ]);
    }

    /**
     * POST /api/dispatch
     * Create a dispatch
     */
    public function store(Request $request)
    {
        $request->validate([
            'reservation_id'    => 'required|exists:reservations,id',
            'driver_id'         => 'nullable|integer',
            'start_location'    => 'required|string',
            'end_location'      => 'required|string',
            'dispatch_date'     => 'required|date',
            'dispatch_time'     => 'required',
            'estimated_arrival' => 'required|date',
        ]);

        try {
            $dispatch = DB::transaction(function () use ($request) {

                $reservation = Reservation::with('vehicle')
                    ->findOrFail($request->reservation_id);

                if ($reservation->status === 'Dispatched') {
                    return response()->json([
                        'message' => 'Already dispatched'
                    ], 409);
                }

                $vehicle = $reservation->vehicle;

                $dispatch = Dispatch::create([
                    'reservation_id'    => $reservation->id,
                    'vehicle_id'        => $vehicle->id,
                    'driver_id'         => $request->driver_id,
                    'start_location'    => $request->start_location,
                    'end_location'      => $request->end_location,
                    'dispatch_date'     => $request->dispatch_date,
                    'dispatch_time'     => $request->dispatch_time,
                    'estimated_arrival' => $request->estimated_arrival,
                    'dispatched_at'     => now(),
                ]);

                $reservation->update(['status' => 'Dispatched']);

                if ($vehicle) {
                    $vehicle->update(['status' => 'In-Use']);
                }

                return $dispatch;
            });

            return response()->json([
                'message' => 'Dispatch created successfully',
                'dispatch' => $dispatch
            ], 201);
        } catch (\Exception $e) {
            Log::error("Dispatch API Error: " . $e->getMessage());

            return response()->json([
                'message' => 'Failed to create dispatch',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function accept(Request $request, $id)
    {
        $dispatch = Dispatch::findOrFail($id);

        // Prevent double actions
        if ($dispatch->status !== 'pending') {
            return response()->json([
                'message' => 'Dispatch already processed'
            ], 409);
        }

        $dispatch->update([
            'status' => 'accepted',
            'driver_id' => $request->driver_id,
        ]);

        return response()->json([
            'message' => 'Dispatch accepted',
            'dispatch' => $dispatch
        ]);
    }
    /**
     * POST /api/dispatch/{id}/complete
     * Mark dispatch as completed
     */
    public function complete(Request $request, $id)
    {
        try {
            return DB::transaction(function () use ($id) {

                $dispatch = Dispatch::with(['reservation', 'vehicle'])->findOrFail($id);

                // ✅ Only accepted trips can be completed
                if ($dispatch->status !== 'accepted') {
                    return response()->json([
                        'message' => 'Only accepted dispatches can be completed'
                    ], 409);
                }

                // Update dispatch
                $dispatch->update([
                    'status' => 'completed'
                ]);

                // Update reservation
                if ($dispatch->reservation) {
                    $dispatch->reservation->update([
                        'status' => 'Completed'
                    ]);
                }

                // Update vehicle
                if ($dispatch->vehicle) {
                    $dispatch->vehicle->update([
                        'status' => 'Available'
                    ]);
                }

                return response()->json([
                    'message'  => 'Dispatch completed successfully',
                    'dispatch' => $dispatch
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('Complete dispatch failed', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Failed to complete dispatch'
            ], 500);
        }
    }
}