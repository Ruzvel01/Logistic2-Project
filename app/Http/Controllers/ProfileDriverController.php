<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profiledriver; // or Driver
use Illuminate\Support\Facades\Storage;

class ProfileDriverController extends Controller
{
    public function index()
    {
        $drivers = Profiledriver::all();
        return view('Driversprofile.index', compact('drivers'));
    }

  public function edit($id)
{
    $drivers = Profiledriver::all(); // Kunin lahat para sa listahan
    $driverToEdit = Profiledriver::findOrFail($id); // Yung specific na i-eedit
    
    // Ibalik sa index view pero may kasamang driverToEdit
    return view('Driversprofile.index', compact('drivers', 'driverToEdit'));
}
    public function update(Request $request, $id)
    {
        $driver = Profiledriver::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:profiledrivers,username,' . $driver->id,
            'email' => 'required|email|unique:profiledrivers,email,' . $driver->id,
            'phone' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            if ($driver->profile_picture) {
                Storage::delete($driver->profile_picture);
            }
            $driver->profile_picture = $request->file('profile_picture')->store('driver_profiles');
        }

        $driver->update($request->only('name', 'username', 'email', 'phone', 'profile_picture'));

        return redirect()->route('Driversprofile.index')->with('success', 'Driver updated successfully!');
    }
}