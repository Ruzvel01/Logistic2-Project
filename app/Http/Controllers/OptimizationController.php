<?php


namespace App\Http\Controllers;

use App\Models\Optimization;
use Illuminate\Http\Request;

class OptimizationController extends Controller
{
    public function index()
    {
        $optimizations = Optimization::latest()->get();
        return view('optimizations.index', compact('optimizations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:cost,driver,trip,vehicle',
            'value' => 'nullable|numeric',
            'status' => 'sometimes|boolean',
        ]);

        Optimization::create($request->all());

        return redirect()->back()->with('success', 'Optimization added successfully.');
    }

    public function destroy($id)
    {
        Optimization::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Optimization deleted.');
    }
}
