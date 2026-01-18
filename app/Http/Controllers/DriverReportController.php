<?php

namespace App\Http\Controllers;

use App\Models\DriverReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DriverReportController extends Controller
{
    public function index() {
        $reports = DriverReport::orderBy('cost_date', 'desc')->get();

        // Initialize empty collection
        $drivers = collect();

        try {
            $response = Http::get(env('DRIVER_PORTAL_API_URL') . '/api/drivers');

            if ($response->ok()) {
                // Convert API JSON to objects
                $drivers = collect($response->json())->map(function ($driver) {
                    return (object) [
                        'id'        => $driver['id'],
                        'name'      => $driver['name'],
                        'is_active' => $driver['is_online'] ?? null,
                    ];
                });
            }
        } catch (\Exception $e) {
            Log::error("Driver API error: " . $e->getMessage());
        }

        return view('driver_reports.index', compact('reports', 'drivers'));
    }

    public function store(Request $request) {
        $request->validate([
            'driver_id' => 'required',
            'type' => 'required|in:toll,parking,maintenance',
            'amount' => 'required|numeric',
            'cost_date' => 'required|date',
            'description' => 'nullable|string',
            'proof' => 'nullable|file|mimes:jpg,png,pdf'
        ]);

        $data = $request->all();

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store('proofs', 'public');
        }

        DriverReport::create($data);

        return redirect()->back()->with('success', 'Report added successfully!');
    }

    public function destroy($id) {
        $report = DriverReport::findOrFail($id);

        if ($report->proof) {
            Storage::disk('public')->delete($report->proof);
        }

        $report->delete();

        return redirect()->back()->with('success', 'Report deleted successfully!');
    }
}
