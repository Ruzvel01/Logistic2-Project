<?php

// app/Http/Controllers/CostController.php
namespace App\Http\Controllers;

use App\Models\Cost;
use Illuminate\Http\Request;

class CostController extends Controller
{
   public function index()
{
    $tolls = Cost::where('type', 'toll')->get();
    $parks = Cost::where('type', 'parking')->get();
    $maintenance = Cost::where('type', 'maintenance')->get();
    
    // Dagdagan ito para sa table sa ibaba
    $all_costs = Cost::orderBy('cost_date', 'desc')->get(); 

    return view('costs.index', compact(
        'tolls',
        'parks',
        'maintenance',
        'all_costs' // I-pass ito sa view
    ));
}

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'amount' => 'required|numeric',
            'cost_date' => 'required|date',
        ]);

        Cost::create($request->all());

        return redirect()->back()->with('success', 'Cost added successfully');
    }

    public function destroy($id)
{
    Cost::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Record deleted successfully');
}
}
