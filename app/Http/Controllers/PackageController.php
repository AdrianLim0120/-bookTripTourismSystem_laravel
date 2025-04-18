<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PackageController extends Controller
{

    public function show($id)
    {
        if (Gate::denies('access-user')) {
            abort(403, 'Only users can access this page.');
        }
        $package = Package::findById($id); // Use the scope to find the package by ID

        if (!$package) {
            return redirect()->route('home')->with('error', 'Package not found.');
        }

        return view('packages.show', compact('package'));
    }

    public function showCreateForm()
    {
        if (Gate::denies('access-admin')) {
            abort(403, 'Only admins can access this page.');
        }

        return view('admin.packages.createForm');
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'package_name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'date' => 'required|date|after_or_equal:today',
            'photo_path' => 'nullable|url'
        ]);

        // Set default active status
        $validated['is_active'] = true;

        Package::create($validated);

        return redirect()->route('admin')
            ->with('success', 'Package created successfully!');
    }


    public function showUpdateForm($id)
    {
        if (Gate::denies('access-admin')) {
            abort(403, 'Only admins can access this page.');
        }
        $package = Package::findOrFail($id);
        return view('admin.packages.updateForm', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $validated = $request->validate([
            'package_name' => 'required|string|max:255',
            'description' => 'required|string',
            'photo_path' => 'nullable|url'
        ]);

        $package->update($validated);

        return redirect()->route('admin')->with('success', 'Package updated successfully!');
    }

    public function inactive($id)
    {
        if (Gate::denies('access-admin')) {
            abort(403, 'Only admins can access this page.');
        }

        // Update only the is_active column to 0
        Package::findOrFail($id)->update(['is_active' => 0]);

        return redirect()->route('admin')->with('inactiveAlert', [
            'type'    => 'success',
            'message' => 'Package marked as inactive!'
        ]);
    }

    function destroy($id)
    {
        // Package::find($id)->delete();
        // return redirect()->route('admin');

        if (Gate::denies('access-admin')) {
            abort(403, 'Only admins can access this page.');
        }

        $package = Package::findOrFail($id);

        $bookingCount = $package->bookings()->count();

        if ($bookingCount > 0) {
            return redirect()
                ->route('admin')
                ->with('deleteAlert', [
                    'type'    => 'error',
                    'message' => "Cannot delete package - it has {$bookingCount} booking(s)!"
                ]);
        }

        $package->delete();

        return redirect()
            ->route('admin')
            ->with('deleteAlert', [
                'type'    => 'success',
                'message' => 'Package deleted successfully!'
            ]);
    }
}