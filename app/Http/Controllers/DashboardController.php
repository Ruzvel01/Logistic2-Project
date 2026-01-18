<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Support\Facades\Http;
use App\Models\Cost;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        // Count vehicles
        $totalVehicles = Vehicle::count();
        // ALWAYS collection
        $drivertables = collect();

        $parkingTotal = Cost::where('type', 'parking')->sum('amount');
        $tollTotal = Cost::where('type', 'toll')->sum('amount');
        $maintenanceTotal = Cost::where('type', 'maintenance')->sum('amount');
        $overallCost = $parkingTotal + $tollTotal + $maintenanceTotal;

        try {
            $url = config('services.driver_system.url') . '/api/drivers';
            $response = Http::get($url);

            if ($response->successful()) {
                // Decode manually to avoid wrapping issues
                $drivers = json_decode($response->body(), true);

                // Map to objects for easy access in view
                $drivertables = collect($drivers)->map(function ($driver) {
                    return (object) [
                        'id'        => $driver['id'] ?? null,
                        'name'      => $driver['name'] ?? 'No Name',
                        'is_active' => !empty($driver['is_online']),
                    ];
                });
            } else {
                Log::error('Driver API returned error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Driver API fetch failed', [
                'message' => $e->getMessage(),
            ]);
        }

        $onlineCount = $drivertables->where('is_active', true)->count();
        $offlineCount = $drivertables->where('is_active', false)->count();
        return view('dashboard.dashboard', compact(
            'totalVehicles',
            'drivertables',
            'onlineCount',   // Ipasa sa view
            'offlineCount',
            'parkingTotal',     // Ipasa sa view
            'tollTotal',        // Ipasa sa view
            'maintenanceTotal', // Ipasa sa view
            'overallCost'
        ));
    }
}
