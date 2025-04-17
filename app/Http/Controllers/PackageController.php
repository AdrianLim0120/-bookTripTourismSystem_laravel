<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function show($id)
    {
        $package = Package::findById($id); // Use the scope to find the package by ID

        if (!$package) {
            return redirect()->route('home')->with('error', 'Package not found.');
        }

        return view('packages.show', compact('package'));
    }


    public function showUpdateForm($id)
    {
        $package = Package::findOrFail($id);
        return view('packages.updateForm', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $validated = $request->validate([
            'package_name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $package->update($validated);

        return redirect()->route('admin')->with('success', 'Package updated successfully!');
    }

    public function inactive(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        // Update only the is_active column to 0
        $package->update(['is_active' => 0]);

        return redirect()->route('admin')->with('success', 'Package marked as inactive!');
    }

    function destroy($id)
    {
        Package::find($id)->delete();
        return redirect()->route('admin');
    }
}