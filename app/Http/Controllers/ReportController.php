<?php

// app/Http/Controllers/ReportController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::latest()->get();
        return view('reports.index', compact('reports'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'report_type' => 'required',
            'trip_id' => 'nullable|string',
            'driver_id' => 'nullable|string',
            'vehicle_id' => 'nullable|string',
            'amount' => 'nullable|numeric',
            'location' => 'nullable|string',
            'reference' => 'nullable|string',
            'description' => 'nullable|string',
            'report_datetime' => 'required|date',
            'proof' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store('reports', 'public');
        }

        Report::create($data);

        return back()->with('success', 'Report added successfully');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return back()->with('success', 'Report deleted');
    }
}
